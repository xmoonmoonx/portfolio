// js/config/api.js

/**
 * API CONFIG
 * ----------
 * Centralized constants for API endpoints, sprite bases, and paging behavior.
 *
 * Responsibilities:
 * - provide stable base URLs for PokéAPI + sprite CDN
 * - provide endpoint segment names (so URLs are composed consistently)
 * - provide paging/chunking knobs used by API + sidebar loading
 *
 * Does NOT:
 * - contain domain rules (e.g. stat caps)
 * - contain UI layout numbers
 *
 * If something breaks:
 * - 404s / wrong URLs -> check endpoint segment constants + BASE values
 * - sidebar loading behavior -> check SIDEBAR_* constants
 */

export const POKEAPI_BASE = "https://pokeapi.co/api/v2";

// Endpoint segments (compose as `${POKEAPI_BASE}/${ENDPOINT}/...`)
export const POKEMON_ENDPOINT = "pokemon";
export const SPECIES_ENDPOINT = "pokemon-species";
export const GENERATION_ENDPOINT = "generation";

// Sprite CDN base (compose as `${SPRITES_BASE}/${id}.png` or `${SPRITES_BASE}/shiny/${id}.png`)
export const SPRITES_BASE =
  "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon";

// Paging
export const SPECIES_PAGE_SIZE = 100;
export const GENERATION_LIST_LIMIT = 100;

// Sidebar rendering / loading behavior
export const SIDEBAR_INITIAL_RENDER = 80;
export const SIDEBAR_CHUNK_SIZE = 50;
export const SIDEBAR_ROOT_MARGIN = "600px 0px";
