// js/api/evolution.js

/**
 * EVOLUTION API
 * -------------
 * Fetches an evolution chain by URL (species.evolution_chain.url).
 *
 * Responsibilities:
 * - fetch raw evolution chain JSON by URL
 * - support AbortController via { signal }
 * - session-only in-memory cache
 * - de-duplicate in-flight requests for the same URL
 *
 * Inputs:
 * - fetchEvolutionChainByUrl(url, { signal? })
 *
 * Outputs:
 * - Promise<evolutionChainJson>
 *
 * If something breaks:
 * - evolution never renders -> check selectionOrchestrator + ui/evolution.js
 * - frequent refetches -> check cache/inflight maps
 */

const cache = new Map(); // url -> raw JSON
const inflight = new Map(); // url -> Promise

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

export function fetchEvolutionChainByUrl(url, { signal } = {}) {
  const key = String(url ?? "").trim();
  if (!key) throw new Error("fetchEvolutionChainByUrl: missing url");

  if (cache.has(key)) return Promise.resolve(cache.get(key));
  if (inflight.has(key)) return inflight.get(key);

  const p = fetchJson(key, { signal })
    .then((json) => {
      cache.set(key, json);
      inflight.delete(key);
      return json;
    })
    .catch((err) => {
      inflight.delete(key);
      throw err;
    });

  inflight.set(key, p);
  return p;
}
