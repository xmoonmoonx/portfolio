// js/state/store.js

/**
 * STATE STORE (SELECTION)
 * ----------------------
 * Minimal global state holder for app-wide selection state.
 *
 * Responsibilities:
 * - store the currently selected Pokémon ID
 * - publish a selection change event when the selection updates
 *
 * Inputs:
 * - setSelectedPokemonId(id)
 *
 * Outputs (events):
 * - selection:changed ({ id })
 *
 * Does NOT:
 * - fetch data
 * - perform side effects beyond event publication
 * - manage derived state
 *
 * If something breaks:
 * - selection not updating -> check callers of setSelectedPokemonId
 * - downstream UI not reacting -> check selectionOrchestrator subscription
 */

import { publish } from "../events/bus.js";

const state = {
  selectedPokemonId: null,
};

export function getState() {
  return state;
}

export function setSelectedPokemonId(id) {
  if (state.selectedPokemonId === id) return;
  state.selectedPokemonId = id;
  publish("selection:changed", { id });
}