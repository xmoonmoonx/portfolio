// js/api/generation.js

/**
 * GENERATION API
 * --------------
 * Provides (generation id + region name) given a generation URL.
 *
 * Responsibilities:
 * - fetch and normalize generation info: { id, name, region }
 * - session-only in-memory cache by generation.url
 * - de-duplicate in-flight requests by generation.url
 * - optionally preload generation -> region mapping at app startup
 *
 * Inputs:
 * - preloadGenerationRegions({ signal? })
 * - getGenerationInfoByUrl(url, { signal? })
 *
 * Outputs:
 * - Promise<{ id, name, region } | null>
 *
 * If something breaks:
 * - generation/region missing -> check species.generation.url is present
 * - excessive refetch -> check cache/inflight usage
 */

const genUrlToInfo = new Map(); // key: generation.url, value: { id, name, region }
const inflight = new Map(); // key: generation.url, value: Promise

let preloadPromise = null;

function capitalize(s) {
  if (!s) return "";
  return s.charAt(0).toUpperCase() + s.slice(1);
}

async function fetchJson(url, { signal } = {}) {
  const res = await fetch(url, { signal });

  if (!res.ok) {
    const err = new Error(`PokéAPI request failed: ${res.status} ${res.statusText}`);
    err.status = res.status;
    err.url = url;
    throw err;
  }

  return res.json();
}

async function fetchGenerationInfoByUrl(url, { signal } = {}) {
  const key = String(url ?? "").trim();
  if (!key) return null;

  if (genUrlToInfo.has(key)) return genUrlToInfo.get(key);
  if (inflight.has(key)) return inflight.get(key);

  const p = fetchJson(key, { signal })
    .then((gen) => {
      const info = {
        id: gen.id,
        name: gen.name, // e.g. "generation-i"
        region: capitalize(gen.main_region?.name ?? ""),
      };
      genUrlToInfo.set(key, info);
      inflight.delete(key);
      return info;
    })
    .catch((err) => {
      inflight.delete(key);
      throw err;
    });

  inflight.set(key, p);
  return p;
}

// Call once at app start.
// Fetches the list of generations, then fetches each generation's main_region.
export function preloadGenerationRegions({ signal } = {}) {
  if (preloadPromise) return preloadPromise;

  preloadPromise = fetchJson("https://pokeapi.co/api/v2/generation?limit=100", { signal })
    .then((data) => {
      const gens = data?.results ?? [];
      // Preload generation -> main_region for all gens
      return Promise.all(gens.map((g) => fetchGenerationInfoByUrl(g.url, { signal })));
    })
    .catch((err) => {
      // If preload fails, we can still fetch on-demand later.
      console.warn("[generations] preload failed, will fetch on-demand", err);
      return [];
    });

  return preloadPromise;
}

// Used by the orchestrator to guarantee info is ready for current selection
export function getGenerationInfoByUrl(url, { signal } = {}) {
  return fetchGenerationInfoByUrl(url, { signal });
}