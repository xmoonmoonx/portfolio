// js/ui/details.js

/**
 * DETAILS UI
 * ----------
 * Renders the selected Pokémon’s core details (hero + body) and publishes
 * a request to add the current Pokémon to the team.
 *
 * Inputs (events):
 * - details:loading ({ id })
 * - details:core-ready ({ pokemon, species, isShiny, generationInfo })
 * - details:error ({ id? })
 *
 * Outputs (events):
 * - team:add-requested ({ pokemonId, defaultName, isShiny, primaryType, types, stats })
 *
 * Does NOT:
 * - fetch data (selectionOrchestrator owns that)
 * - persist data (teamStore owns localStorage)
 *
 * If something breaks:
 * - blank details -> check event subscriptions in main.js + orchestrator publishing
 * - wrong theme colors -> check --primary-type being set + CSS usage
 * - add-to-team does nothing -> check team:add-requested subscription in main.js
 */

import { drawPokemonStats } from "./statsCanvas.js";
import { publish } from "../events/bus.js";
import { setSelectedPokemonId } from "../state/store.js";
import { TYPE_COLORS } from "../config/ui.js";
import { t } from "../i18n/i18n.js";
import { pickByLanguage } from "../i18n/speciesText.js";

let lastRequestedId = null;
let lastCorePayload = null; // for re-render on language change (no refetch)

// Wire retry once (module init)
(function initRetryButton() {
  const retryBtn = document.getElementById("details-retry");
  if (!retryBtn) return;

  retryBtn.addEventListener("click", () => {
    if (!lastRequestedId) return;
    setSelectedPokemonId(lastRequestedId);
  });
})();

function renderTypeBadges(pokemon) {
  const wrap = document.createElement("div");
  wrap.className = "type-badges";

  const typesSorted = [...(pokemon.types ?? [])].sort((a, b) => a.slot - b.slot);

  for (const tSlot of typesSorted) {
    const typeName = tSlot.type.name;

    const badge = document.createElement("span");
    badge.className = "type-badge";
    badge.textContent = typeName;
    badge.style.backgroundColor = TYPE_COLORS[typeName] ?? "#999";
    badge.style.color = "#000";

    wrap.appendChild(badge);
  }

  const types = typesSorted.map((x) => x.type.name);

  return {
    wrap,
    primaryType: typesSorted[0]?.type?.name ?? null,
    types,
  };
}

function showErrorPanel(visible) {
  const errorEl = document.getElementById("details-error");
  if (!errorEl) return;
  errorEl.hidden = !visible;
}

export function renderDetailsLoading({ id }) {
  lastRequestedId = id;
  lastCorePayload = null;

  const hero = document.getElementById("details-hero-main");
  const body = document.getElementById("details-body");
  const heroCard = document.getElementById("details-hero");

  showErrorPanel(false);

  heroCard?.classList.remove("is-visible");
  body?.classList.remove("is-visible");

  const padded = String(id).padStart(3, "0");
  if (hero) hero.textContent = t("details.loading", { id: padded });
  if (body) body.textContent = "";
}

export function renderDetailsCore(payload) {
  // store for i18n re-render (no refetch)
  lastCorePayload = payload;

  const { pokemon, species, isShiny, generationInfo } = payload;

  const hero = document.getElementById("details-hero-main");
  const body = document.getElementById("details-body");
  const heroCard = document.getElementById("details-hero");
  if (!hero || !body) return;

  showErrorPanel(false);

  heroCard?.classList.add("is-visible");
  body.classList.add("is-visible");

  hero.textContent = "";
  body.textContent = "";

  const id = pokemon.id;

  // Species text: localized name/genus/flavor using cached species JSON.
  const nameEntry = pickByLanguage(species?.names);
  const name = nameEntry?.name || pokemon.name;

  const artworkUrl = isShiny
    ? pokemon.sprites?.other?.["official-artwork"]?.front_shiny
    : pokemon.sprites?.other?.["official-artwork"]?.front_default;

  const img = document.createElement("img");
  img.src = artworkUrl || "";
  img.alt = name;
  img.width = 256;
  img.height = 256;
  img.onerror = () => {
    if (img.dataset.fallbackApplied === "1") return;
    img.dataset.fallbackApplied = "1";
    img.src = "images/placeholder-unown.png";
  };

  const isLegendary = species?.is_legendary === true;
  const isMythical = species?.is_mythical === true;

  let raritySymbol = "";
  if (isLegendary) raritySymbol = "★ ";
  else if (isMythical) raritySymbol = "✦ ";

  const title = document.createElement("h2");
  title.textContent = `${raritySymbol}${name} (#${String(id).padStart(3, "0")})`;

  // Append title first (so genus sits under it)
  hero.appendChild(title);

  const genusEntry = pickByLanguage(species?.genera);
  if (genusEntry?.genus) {
    const genus = document.createElement("p");
    genus.className = "pokemon-genus";
    genus.textContent = genusEntry.genus;
    hero.appendChild(genus);
  }

  hero.appendChild(img);

  const { wrap: typeBadgesEl, primaryType, types } = renderTypeBadges(pokemon);

  const stats = (pokemon.stats ?? []).map((s) => ({
    name: s.stat.name,
    value: s.base_stat,
  }));

  const primaryColor = primaryType ? TYPE_COLORS[primaryType] : null;
  const details = document.getElementById("details");
  if (details && primaryColor) {
    details.style.setProperty("--primary-type", primaryColor);
  }

  const hw = document.createElement("p");
  const h = (pokemon.height / 10).toFixed(1);
  const w = (pokemon.weight / 10).toFixed(1);
  hw.textContent = t("details.hw", { h, w });

  const gen = document.createElement("p");
  const genId = generationInfo?.id;
  const region = generationInfo?.region;
  gen.textContent =
    genId && region
      ? t("details.generation", { gen: genId, region })
      : t("details.generationUnknown");

  const desc = document.createElement("p");
  const flavorEntry = pickByLanguage(species?.flavor_text_entries);
  desc.textContent =
    flavorEntry?.flavor_text?.replace(/\f/g, " ").replace(/\n/g, " ").trim() ||
    t("details.noDescription");

  const addBtn = document.createElement("button");
  addBtn.id = "add-to-team";
  addBtn.type = "button";
  addBtn.textContent = t("details.addToTeam");
  addBtn.addEventListener("click", () => {
    publish("team:add-requested", {
      pokemonId: pokemon.id,
      defaultName: name, // localized display name (falls back to API name)
      isShiny: Boolean(isShiny),
      primaryType,
      types,
      stats,
    });
  });

  const row = document.createElement("div");
  row.className = "details-body-row";

  const left = document.createElement("div");
  left.className = "details-body-left";

  const right = document.createElement("div");
  right.className = "details-body-right";

  left.append(typeBadgesEl, hw, gen, desc, addBtn);

  const canvas = document.createElement("canvas");
  canvas.id = "stats-canvas";
  canvas.width = 320;
  canvas.height = 180;
  right.appendChild(canvas);

  row.append(left, right);
  body.appendChild(row);

  drawPokemonStats(canvas, pokemon);
}

export function rerenderDetailsForLanguageChange() {
  if (!lastCorePayload) return;
  renderDetailsCore(lastCorePayload);
}

export function renderDetailsError({ id } = {}) {
  if (id != null) lastRequestedId = id;
  lastCorePayload = null;

  document.getElementById("details-hero")?.classList.remove("is-visible");
  document.getElementById("details-body")?.classList.remove("is-visible");

  showErrorPanel(true);

  const hero = document.getElementById("details-hero-main");
  const body = document.getElementById("details-body");
  if (hero) hero.textContent = "";
  if (body) body.textContent = "";
}