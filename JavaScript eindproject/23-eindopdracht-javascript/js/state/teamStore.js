// js/state/teamStore.js

/**
 * TEAM STORE
 * ----------
 * Owns the user's team state (max 6), persistence to localStorage, and emits events
 * when the team changes.
 *
 * Inputs:
 * - addToTeam({ pokemonId, nickname, isShiny, primaryType, types, stats })
 * - removeFromTeam(instanceId)
 * - updateNickname(instanceId, nickname)
 * - initTeamFromStorage()
 *
 * Outputs (events):
 * - team:changed ({ team })
 * - team:error ({ code: "TEAM_FULL" })
 *
 * Persistence:
 * - localStorage key: "pokedex.team.v1"
 *
 * If something breaks:
 * - team not persisting -> check localStorage + STORAGE_KEY
 * - UI not updating -> ui/team.js subscription to team:changed
 * - duplicates/identity bugs -> instanceId generation + remove/update lookups
 */

import { publish } from "../events/bus.js";

const STORAGE_KEY = "pokedex.team.v1";

function loadTeamFromStorage() {
  const raw = localStorage.getItem(STORAGE_KEY);
  if (!raw) return [];
  try {
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed : [];
  } catch {
    return [];
  }
}

function saveTeamToStorage(team) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(team));
}

const state = {
  team: loadTeamFromStorage(),
};

export function getTeam() {
  return state.team;
}

export function initTeamFromStorage() {
  publish("team:changed", { team: state.team });
}

export function addToTeam({
  pokemonId,
  nickname,
  isShiny,
  primaryType,
  types,
  stats,
}) {
  if (state.team.length >= 6) {
    publish("team:error", { code: "TEAM_FULL" });
    return false;
  }

  const instance = {
    instanceId: crypto.randomUUID(),
    pokemonId,
    nickname,
    isShiny,
    primaryType,
    types: Array.isArray(types) ? types : [],
    stats: Array.isArray(stats) ? stats : [],
  };

  state.team.push(instance);
  saveTeamToStorage(state.team);
  publish("team:changed", { team: state.team });
  return true;
}

export function removeFromTeam(instanceId) {
  const idx = state.team.findIndex((m) => m.instanceId === instanceId);
  if (idx === -1) return false;

  state.team.splice(idx, 1); // shift-left happens naturally
  saveTeamToStorage(state.team);
  publish("team:changed", { team: state.team });
  return true;
}

export function updateNickname(instanceId, nickname) {
  const m = state.team.find((x) => x.instanceId === instanceId);
  if (!m) return false;

  const next = String(nickname ?? "").trim();
  if (!next) return false;

  m.nickname = next;
  saveTeamToStorage(state.team);
  publish("team:changed", { team: state.team });
  return true;
}
