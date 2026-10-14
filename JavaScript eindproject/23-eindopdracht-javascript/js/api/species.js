// js/api/species.js

/**
 * SPECIES API
 * -----------
 * Fetches /pokemon-species endpoints from PokéAPI.
 *
 * Responsibilities:
 * - fetch raw species JSON by numeric ID
 * - fetch paginated species list (and the full list via count-first pagination)
 * - support AbortController via { signal }
 * - provide session-only in-memory caches
 * - de-duplicate in-flight requests for the same key
 *
 * Inputs:
 * - fetchSpeciesById(id, { signal? })
 * - fetchSpeciesList(limit, offset, { signal? })
 * - fetchAllSpeciesList({ signal? }) -> [{ name, url }, ...]
 *
 * If something breaks:
 * - list not loading -> check fetchAllSpeciesList + network tab
 * - details missing species -> check fetchSpeciesById + orchestrator
 */

import {
  POKEAPI_BASE,
  SPECIES_ENDPOINT,
  SPECIES_PAGE_SIZE,
} from "../config/api.js";

const BASE = `${POKEAPI_BASE}/${SPECIES_ENDPOINT}`;

// ---- caches ----
// species by id: id -> raw JSON
const speciesCache = new Map();
const speciesInflight = new Map();

// paged list cache: "limit:offset" -> raw page JSON
const listCache = new Map();
const listInflight = new Map();

// full list cache: single key (since your app loads all once)
let allListCache = null;
let allListInflight = null;

function assertValidId(id) {
  const n = Number(id);
  if (!Number.isFinite(n) || n <= 0) {
    throw new Error(`fetchSpeciesById: invalid id "${id}"`);
  }
  return n;
}

async function fetchJson(url, { signal } = {}) {
  const res = await fetch(url, { signal });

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

// Fetch a single page of the species list
export function fetchSpeciesList(limit, offset = 0, { signal } = {}) {
  const l = Number(limit);
  const o = Number(offset);

  if (!Number.isFinite(l) || l <= 0) {
    throw new Error(`fetchSpeciesList: invalid limit "${limit}"`);
  }
  if (!Number.isFinite(o) || o < 0) {
    throw new Error(`fetchSpeciesList: invalid offset "${offset}"`);
  }

  const key = `${l}:${o}`;
  if (listCache.has(key)) return Promise.resolve(listCache.get(key));
  if (listInflight.has(key)) return listInflight.get(key);

  const p = fetchJson(`${BASE}?limit=${l}&offset=${o}`, { signal })
    .then((json) => {
      listCache.set(key, json);
      listInflight.delete(key);
      return json;
    })
    .catch((err) => {
      listInflight.delete(key);
      throw err;
    });

  listInflight.set(key, p);
  return p;
}

// Fetch species by numeric id
export function fetchSpeciesById(id, { signal } = {}) {
  const sid = assertValidId(id);

  if (speciesCache.has(sid)) return Promise.resolve(speciesCache.get(sid));
  if (speciesInflight.has(sid)) return speciesInflight.get(sid);

  const p = fetchJson(`${BASE}/${sid}`, { signal })
    .then((json) => {
      speciesCache.set(sid, json);
      speciesInflight.delete(sid);
      return json;
    })
    .catch((err) => {
      speciesInflight.delete(sid);
      throw err;
    });

  speciesInflight.set(sid, p);
  return p;
}

// Fetch all species results (paged), returns [{ name, url }, ...]
export async function fetchAllSpeciesList({ signal } = {}) {
  if (allListCache) return allListCache;
  if (allListInflight) return allListInflight;

  const pageSize = Number(SPECIES_PAGE_SIZE) || 100;

  allListInflight = (async () => {
    // First page tells us total count
    const first = await fetchJson(`${BASE}?limit=${pageSize}&offset=0`, {
      signal,
    });

    const count = Number(first?.count ?? 0);
    const results = [...(first?.results ?? [])];

    // Fetch remaining pages concurrently
    const pages = [];
    for (let offset = pageSize; offset < count; offset += pageSize) {
      pages.push(fetchJson(`${BASE}?limit=${pageSize}&offset=${offset}`, { signal }));
    }

    const rest = await Promise.all(pages);
    for (const page of rest) {
      results.push(...(page?.results ?? []));
    }

    allListCache = results;
    allListInflight = null;
    return results;
  })().catch((err) => {
    // don’t cache failures; allow retry
    allListInflight = null;
    throw err;
  });

  return allListInflight;
}