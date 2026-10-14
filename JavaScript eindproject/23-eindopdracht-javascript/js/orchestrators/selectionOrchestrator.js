// js/orchestrators/selectionOrchestrator.js

/**
 * SELECTION ORCHESTRATOR
 * ----------------------
 * Owns the lifecycle of "a Pokémon is selected" end-to-end:
 * - starts fetches for pokemon + species (atomic core)
 * - cancels previous in-flight requests (AbortController)
 * - prevents stale results from committing (selectionToken / requestId)
 * - emits UI events for loading, success, error
 * - triggers evolution chain fetch separately and clears it on selection change
 *
 * Inputs:
 * - store selection changes (selectedPokemonId)
 *
 * Outputs (events):
 * - details:loading
 * - details:core-ready ({ pokemon, species, isShiny, generationInfo? })
 * - details:error
 * - evolution:clear
 * - evolution:ready
 *
 * Does NOT:
 * - touch DOM
 * - store state beyond current in-flight controller/token
 * - decide UI layout
 *
 * If something breaks:
 * - selection changes not detected -> state/store.js
 * - data missing -> api/pokemon.js / api/species.js / api/generation.js
 * - UI not updating -> ui/details.js / ui/evolution.js subscriptions
 *
 * NOTE:
 * In rare flaky-network transitions (sleep → hotspot / reconnect), fetch() can hang
 * for a long time without resolving or rejecting, leaving the UI in a loading state.
 * A minimal robustness upgrade would be an orchestrator-level timeout around the
 * core Promise.all to guarantee a terminal state (details:core-ready or details:error).
 */

import { subscribe, publish } from "../events/bus.js";
import { fetchPokemonById } from "../api/pokemon.js";
import { fetchSpeciesById } from "../api/species.js";
import { fetchEvolutionChainByUrl } from "../api/evolution.js";
import { getGenerationInfoByUrl } from "../api/generation.js";

let hasInit = false;

export function initSelectionOrchestrator() {
  if (hasInit) return;
  hasInit = true;

  let currentController = null;
  let selectionToken = 0;

  let shinyTimeoutId = null;
  let shinyPendingForToken = null;

  subscribe("selection:changed", ({ id }) => {
    // If we had a pending shiny message for the *current* selection, and the user changed selection, they "ran away".
    if (shinyTimeoutId && shinyPendingForToken === selectionToken) {
      clearTimeout(shinyTimeoutId);
      shinyTimeoutId = null;
      shinyPendingForToken = null;
      console.log("A shiny Pokémon appeared, but you ran away?!");
    }

    selectionToken += 1;
    const token = selectionToken;

    if (currentController) currentController.abort();
    currentController = new AbortController();
    const { signal } = currentController; // capture per-selection signal

    publish("details:loading", { id });
    publish("evolution:clear", { id });

    const isShiny = Math.random() < 0.1;

    Promise.all([
      fetchPokemonById(id, { signal }),
      fetchSpeciesById(id, { signal }),
    ])
      .then(([pokemon, species]) => {
        if (token !== selectionToken) return;

        if (isShiny) {
          shinyPendingForToken = token;
          shinyTimeoutId = setTimeout(() => {
            if (token === selectionToken) console.log("A shiny Pokémon has appeared!");
            shinyTimeoutId = null;
            shinyPendingForToken = null;
          }, 2000);
        }

        const genUrl = species?.generation?.url;

        return getGenerationInfoByUrl(genUrl, { signal })
          .catch(() => null)
          .then((generationInfo) => {
            if (token !== selectionToken) return;

            publish("details:core-ready", {
              pokemon,
              species,
              isShiny,
              generationInfo,
            });

            const evoUrl = species?.evolution_chain?.url;
            if (!evoUrl) return;

            return fetchEvolutionChainByUrl(evoUrl, { signal }).then((chain) => {
              if (token !== selectionToken) return;
              publish("evolution:ready", { id: pokemon.id, chain });
            });
          });
      })
      .catch((err) => {
        if (err?.name === "AbortError") return;
        if (token !== selectionToken) return;
        publish("details:error", { id, err });
      });
  });
}