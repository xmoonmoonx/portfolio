// js/api/pokemon.js

/**
 * POKÉMON API
 * -----------
 * Fetches /pokemon/:id from PokéAPI.
 *
 * Responsibilities:
 * - fetch raw Pokémon JSON by numeric ID
 * - support AbortController via { signal }
 * - provide session-only in-memory cache
 * - de-duplicate in-flight requests for the same ID
 *
 * Inputs:
 * - fetchPokemonById(id, { signal? })
 *
 * Outputs:
 * - Promise<pokemonJson>
 *
 * If something breaks:
 * - network/HTTP issues -> check thrown error details in orchestrator catch()
 * - stale/duplicate requests -> check inflight map + cache map
 */

const BASE = "https://pokeapi.co/api/v2/pokemon";

// session-only cache: id -> raw JSON
const cache = new Map();

// in-flight de-dup: id -> Promise
const inflight = new Map();

function assertValidId(id) {
  const n = Number(id);
  if (!Number.isFinite(n) || n <= 0) {
    throw new Error(`fetchPokemonById: invalid id "${id}"`);
  }
  return n;
}

async function fetchJson(url, { signal } = {}) {
  const res = await fetch(url, { signal });

  // fetch only rejects on network errors; HTTP 404/500 still resolve
  if (!res.ok) {
    const err = new Error(
      `PokéAPI request failed: ${res.status} ${res.statusText}`,
    );
    err.status = res.status;
    err.url = url;
    throw err;
  }

  return res.json();
}

export function fetchPokemonById(id, { signal } = {}) {
  const pid = assertValidId(id);

  if (cache.has(pid)) return Promise.resolve(cache.get(pid));
  if (inflight.has(pid)) return inflight.get(pid);

  const p = fetchJson(`${BASE}/${pid}`, { signal })
    .then((json) => {
      cache.set(pid, json);
      inflight.delete(pid);
      return json;
    })
    .catch((err) => {
      inflight.delete(pid);
      throw err;
    });

  inflight.set(pid, p);

  return p;
}
