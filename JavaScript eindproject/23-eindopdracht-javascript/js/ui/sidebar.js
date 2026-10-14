// js/ui/sidebar.js

/**
 * SIDEBAR UI
 * ----------
 * Renders the scrollable Pokémon sidebar grid using the full species list.
 *
 * Responsibilities:
 * - fetch all species list (URLs) once and render incrementally (chunking)
 * - use an IntersectionObserver + sentinel to append more items as you scroll
 * - handle sidebar item clicks -> setSelectedPokemonId(id)
 * - keep the .is-selected highlight consistent with selection changes:
 *   - if the selected Pokémon is already rendered, highlight immediately
 *   - if not yet rendered, highlight it when its card eventually renders
 *
 * Inputs:
 * - fetchAllSpeciesList() -> [{ name, url }, ...]
 * - selection:changed events
 *
 * Outputs:
 * - setSelectedPokemonId(id)
 */

import { fetchAllSpeciesList } from "../api/species.js";
import { setSelectedPokemonId } from "../state/store.js";
import { subscribe } from "../events/bus.js";
import {
  SPRITES_BASE,
  SIDEBAR_INITIAL_RENDER,
  SIDEBAR_CHUNK_SIZE,
  SIDEBAR_ROOT_MARGIN,
} from "../config/api.js";

function spriteUrlById(id) {
  return `${SPRITES_BASE}/${id}.png`;
}

function idFromSpeciesUrl(url) {
  const n = Number(String(url ?? "").split("/").filter(Boolean).pop());
  return Number.isFinite(n) && n > 0 ? n : null;
}

function applyImgFallbackOnce(img) {
  if (img.dataset.fallbackApplied === "1") return;
  img.dataset.fallbackApplied = "1";
  img.src = "images/placeholder-unown.png";
}

export async function initSidebar() {
  const listEl = document.getElementById("sidebar-list");
  const sentinelEl = document.getElementById("sidebar-sentinel");
  const sidebarEl = document.getElementById("sidebar");

  if (!listEl || !sentinelEl) {
    console.warn("sidebar-list or sidebar-sentinel not found in DOM");
    return;
  }

  let selectedId = null;

  function clearSelectedHighlightInDom() {
    const prev = listEl.querySelector("div.is-selected");
    if (prev) prev.classList.remove("is-selected");
  }

  function highlightIfRendered(id) {
    if (!id) return;
    const el = listEl.querySelector(`div[data-id="${id}"]`);
    if (el) el.classList.add("is-selected");
  }

  // Selection can come from sidebar clicks OR elsewhere (e.g. evolution UI)
  subscribe("selection:changed", ({ id }) => {
    selectedId = id ?? null;
    clearSelectedHighlightInDom();
    highlightIfRendered(selectedId);
  });

  // Load all species URLs once
  let allSpecies = [];
  try {
    allSpecies = await fetchAllSpeciesList();
  } catch (err) {
    console.error("failed to load full species list", err);
    return;
  }

  let renderedCount = 0;
  const renderedIds = new Set();

  function makeSidebarCard(id) {
    const item = document.createElement("div");
    item.dataset.id = String(id);

    const img = document.createElement("img");
    img.alt = "";
    img.width = 96;
    img.height = 96;

    img.onerror = () => applyImgFallbackOnce(img);

    // Prefer sprite, but always go through the same guarded fallback path.
    img.src = spriteUrlById(id);

    const label = document.createElement("div");
    label.textContent = `#${String(id).padStart(3, "0")}`;

    item.addEventListener("click", () => {
      setSelectedPokemonId(id);
    });

    item.appendChild(img);
    item.appendChild(label);

    // If this card is the currently selected one, highlight immediately on creation
    if (selectedId && id === selectedId) {
      item.classList.add("is-selected");
    }

    return item;
  }

  function renderNextChunk() {
    if (renderedCount >= allSpecies.length) return;

    const end = Math.min(renderedCount + SIDEBAR_CHUNK_SIZE, allSpecies.length);
    const frag = document.createDocumentFragment();

    for (let i = renderedCount; i < end; i += 1) {
      const species = allSpecies[i];
      const id = idFromSpeciesUrl(species?.url);

      if (!id) continue;
      if (renderedIds.has(id)) continue;
      renderedIds.add(id);

      frag.appendChild(makeSidebarCard(id));
    }

    listEl.appendChild(frag);
    renderedCount = end;
  }

  // Initial render
  listEl.textContent = "";
  renderedCount = 0;
  renderedIds.clear();

  renderNextChunk();
  while (renderedCount < Math.min(SIDEBAR_INITIAL_RENDER, allSpecies.length)) {
    renderNextChunk();
  }

  // Sentinel observer for incremental rendering
  const io = new IntersectionObserver(
    (entries) => {
      const entry = entries[0];
      if (!entry?.isIntersecting) return;

      renderNextChunk();

      if (renderedCount >= allSpecies.length) {
        io.disconnect();
      }
    },
    {
      root: sidebarEl || null,
      rootMargin: SIDEBAR_ROOT_MARGIN,
      threshold: 0,
    },
  );

  io.observe(sentinelEl);
}