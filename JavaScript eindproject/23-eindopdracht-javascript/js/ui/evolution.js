// js/ui/evolution.js

/**
 * EVOLUTION UI
 * ------------
 * Renders the Pokémon evolution chain inside the details view.
 *
 * Responsibilities:
 * - render the evolution chain tree (including branches) from PokéAPI data
 * - display sprites + names for each evolution stage
 * - allow clicking an evolution entry to select that Pokémon
 *
 * Inputs (events / calls):
 * - renderEvolution({ chain }) from the selection orchestrator
 * - clearEvolution() on the "evolution:clear" event (published by the selection orchestrator on selection change)
 *   (i.e., this module itself does NOT subscribe to selection:changed)
 *
 * Outputs:
 * - calls setSelectedPokemonId(id) when a user clicks an evolution entry
 *
 * Characteristics:
 * - purely presentational (DOM creation only)
 * - recursive rendering to support branched evolutions (e.g. Eevee)
 * - no local state; fully driven by inputs
 *
 * Does NOT:
 * - fetch data
 * - store state
 * - know about loading/error states
 *
 * If something breaks:
 * - no evolution shown -> check api/evolution.js + orchestrator wiring
 * - clicks do nothing -> check extractIdFromUrl() and state/store.js
 * - wrong Pokémon selected -> check species.url → id parsing
 */

import { setSelectedPokemonId } from "../state/store.js";
import { SPRITES_BASE } from "../config/api.js";
import { t } from "../i18n/i18n.js";

let lastChainPayload = null; // for re-render on language change (no refetch)

function extractIdFromUrl(url) {
  const str = String(url ?? "");
  const last = str.split("/").filter(Boolean).pop();
  const n = Number(last);
  return Number.isFinite(n) && n > 0 ? n : null;
}

function spriteUrlById(id) {
  return `${SPRITES_BASE}/${id}.png`;
}

function applyImgFallbackOnce(img) {
  if (img.dataset.fallbackApplied === "1") return;
  img.dataset.fallbackApplied = "1";
  img.src = "images/placeholder-unown.png";
}

function createSpeciesRow(species) {
  const row = document.createElement("div");
  row.className = "evo-row";

  const id = extractIdFromUrl(species?.url);

  const img = document.createElement("img");
  img.className = "evo-sprite";
  img.alt = "";
  img.width = 48;
  img.height = 48;

  img.onerror = () => applyImgFallbackOnce(img);

  if (id) img.src = spriteUrlById(id);
  else applyImgFallbackOnce(img);

  const label = document.createElement("div");
  label.className = "evo-label";

  const name = species?.name ?? t("evolution.unknown");

  const number = id ? String(id).padStart(3, "0") : "???";
  label.textContent = `${name} (#${number})`;

  row.appendChild(img);
  row.appendChild(label);

  if (id) {
    row.classList.add("is-clickable");
    row.title = t("evolution.view");
    row.addEventListener("click", () => {
      setSelectedPokemonId(id);
    });
  }

  return row;
}

function renderNodeRecursive(node, parentEl) {
  const wrapper = document.createElement("div");
  wrapper.className = "evo-node";

  wrapper.appendChild(createSpeciesRow(node?.species));

  const children = node?.evolves_to ?? [];
  if (!Array.isArray(children) || children.length === 0) {
    parentEl.appendChild(wrapper);
    return;
  }

  const childrenWrap = document.createElement("div");
  childrenWrap.className = "evo-children";

  if (children.length > 1) {
    const list = document.createElement("ul");
    list.className = "evo-branch-list";

    for (const child of children) {
      const li = document.createElement("li");
      li.className = "evo-branch-item";

      const arrow = document.createElement("div");
      arrow.className = "evo-arrow";
      arrow.textContent = "→";
      li.appendChild(arrow);

      renderNodeRecursive(child, li);
      list.appendChild(li);
    }

    childrenWrap.appendChild(list);
  } else {
    const arrow = document.createElement("div");
    arrow.className = "evo-arrow";
    arrow.textContent = "→";
    childrenWrap.appendChild(arrow);

    renderNodeRecursive(children[0], childrenWrap);
  }

  wrapper.appendChild(childrenWrap);
  parentEl.appendChild(wrapper);
}

export function clearEvolution() {
  lastChainPayload = null;
  const el = document.getElementById("evolution-content");
  if (!el) return;
  el.textContent = "";
}

export function renderEvolution(payload) {
  lastChainPayload = payload;

  const { chain } = payload ?? {};
  const el = document.getElementById("evolution-content");
  if (!el) return;

  el.textContent = "";

  const root = chain?.chain;
  if (!root) {
    el.textContent = t("evolution.none");
    return;
  }

  renderNodeRecursive(root, el);
}

export function rerenderEvolutionForLanguageChange() {
  if (!lastChainPayload) return;
  renderEvolution(lastChainPayload);
}
