// js/main.js

/**
 * APP ENTRYPOINT
 * --------------
 * Boots the app by wiring module subscriptions and one-time initializers.
 *
 * Responsibilities:
 * - subscribe UI modules to bus events
 * - initialize orchestrators/stores
 * - set up mobile overlay open/close behavior
 * - kick off sidebar initialization + generation preloading
 *
 * Does NOT:
 * - fetch Pokémon data directly
 * - render DOM directly (except overlay toggles)
 *
 * If something breaks:
 * - nothing loads -> check console for import errors, then sidebar/orchestrator init
 * - clicking does nothing -> check bus subscriptions + store publish
 * - mobile overlays stuck -> check setupMobileOverlays() + [hidden] CSS rule
 */

import { subscribe, publish } from "./events/bus.js";
import { initSelectionOrchestrator } from "./orchestrators/selectionOrchestrator.js";
import {
  renderDetailsLoading,
  renderDetailsCore,
  renderDetailsError,
  rerenderDetailsForLanguageChange,
} from "./ui/details.js";
import {
  clearEvolution,
  renderEvolution,
  rerenderEvolutionForLanguageChange,
} from "./ui/evolution.js";
import { addToTeam, initTeamFromStorage, getTeam } from "./state/teamStore.js";
import { renderTeamStrip, renderTeamError } from "./ui/team.js";
import { preloadGenerationRegions } from "./api/generation.js";
import { initSidebar } from "./ui/sidebar.js";
import {
  initLanguageFromStorage,
  getLanguage,
} from "./state/i18nStore.js";
import {
  initLanguageSelector,
  syncLanguageSelector,
} from "./ui/languageSelector.js";
import { setI18nLanguage, applyTranslations } from "./i18n/i18n.js";

console.log("app started");

// --- Mobile drawer + team sheet wiring ---
function setupMobileOverlays() {
  const sidebar = document.getElementById("sidebar");
  const teamSheet = document.getElementById("team-sheet");

  const openSidebarBtn = document.getElementById("open-sidebar");
  const openTeamBtn = document.getElementById("open-team");
  const openTeamSheetBtn = document.getElementById("open-team-sheet");
  const closeTeamSheetBtn = document.getElementById("close-team-sheet");

  const backdrop = document.getElementById("backdrop");

  function setBackdropVisible(visible) {
    if (!backdrop) return;
    backdrop.hidden = !visible;
  }

  function closeSidebar() {
    document.body.classList.remove("is-sidebar-open");
    setBackdropVisible(document.body.classList.contains("is-team-open"));
  }

  function openSidebar() {
    document.body.classList.add("is-sidebar-open");
    setBackdropVisible(true);
  }

  function closeTeam() {
    document.body.classList.remove("is-team-open");
    if (teamSheet) teamSheet.hidden = true;
    setBackdropVisible(document.body.classList.contains("is-sidebar-open"));
  }

  function openTeam() {
    document.body.classList.add("is-team-open");
    if (teamSheet) teamSheet.hidden = false;
    setBackdropVisible(true);
  }

  if (openSidebarBtn) openSidebarBtn.addEventListener("click", openSidebar);
  if (openTeamBtn) openTeamBtn.addEventListener("click", openTeam);
  if (openTeamSheetBtn) openTeamSheetBtn.addEventListener("click", openTeam);
  if (closeTeamSheetBtn) closeTeamSheetBtn.addEventListener("click", closeTeam);

  if (sidebar) {
    sidebar.addEventListener("click", (e) => {
      const clickedItem = e.target.closest("#sidebar-list > div");
      if (clickedItem) closeSidebar();
    });
  }

  if (backdrop) {
    backdrop.addEventListener("click", () => {
      closeSidebar();
      closeTeam();
    });
  }

  window.addEventListener("keydown", (e) => {
    if (e.key !== "Escape") return;
    closeSidebar();
    closeTeam();
  });

  const mq = window.matchMedia("(min-width: 901px)");
  mq.addEventListener("change", () => {
    if (mq.matches) {
      closeSidebar();
      closeTeam();
      if (backdrop) backdrop.hidden = true;
    }
  });

  // Safety: ensure desktop never starts with an open sheet
  if (mq.matches && teamSheet) teamSheet.hidden = true;
}

async function boot() {
  // ----- App boot wiring -----
  preloadGenerationRegions();

  // JS-owned selector options first (so syncing works)
  initLanguageSelector();

  // i18n change handler (future changes)
  subscribe("i18n:changed", async ({ language }) => {
    await setI18nLanguage(language);
    applyTranslations(document);
    syncLanguageSelector();

    // re-render dynamic UI with cached data
    publish("team:changed", { team: getTeam() });
    rerenderDetailsForLanguageChange();
    rerenderEvolutionForLanguageChange();
  });

  // Load persisted language (fires i18n:changed once)
  initLanguageFromStorage();

  // CRITICAL: ensure the current locale is loaded before first renders
  await setI18nLanguage(getLanguage());
  applyTranslations(document);
  syncLanguageSelector();

  // Now it’s safe to wire and render everything else
  subscribe("evolution:clear", clearEvolution);
  subscribe("evolution:ready", renderEvolution);

  initSelectionOrchestrator();

  subscribe("details:loading", renderDetailsLoading);
  subscribe("details:core-ready", renderDetailsCore);
  subscribe("details:error", renderDetailsError);

  subscribe("team:add-requested", (payload) => {
    const { pokemonId, defaultName, isShiny, primaryType, types, stats } =
      payload;

    addToTeam({
      pokemonId,
      nickname: defaultName,
      isShiny,
      primaryType,
      types: Array.isArray(types) ? types : [],
      stats: Array.isArray(stats) ? stats : [],
    });
  });

  subscribe("team:changed", renderTeamStrip);
  subscribe("team:error", renderTeamError);

  // First render (after i18n is ready)
  initTeamFromStorage();

  // overlays + sidebar init
  setupMobileOverlays();
  initSidebar();
}

boot();