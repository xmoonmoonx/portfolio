// js/ui/statsCanvas.js

/**
 * STATS CANVAS
 * ------------
 * Renders stat bar charts to <canvas> elements for the Pokédex UI.
 *
 * Responsibilities:
 * - draw base stats for a single Pokémon in the details view
 * - draw combined stat totals for the current team
 *
 * Inputs:
 * - drawPokemonStats(canvasEl, pokemonJson)
 * - drawTeamTotalsStats(canvasEl, totalsObject)
 *
 * Outputs:
 * - draws directly into the provided <canvas> element
 *
 * Does NOT:
 * - fetch data
 * - manage layout or sizing outside the canvas
 * - store state
 *
 * If something breaks:
 * - blank canvas -> check canvas width/height attributes
 * - incorrect values -> check incoming stats/totals shape
 */

const STAT_COLORS = {
  hp: "#FF5959",
  attack: "#F5AC78",
  defense: "#FAE078",
  "special-attack": "#9DB7F5",
  "special-defense": "#A7DB8D",
  speed: "#FA92B2",
};

const STAT_LABELS = {
  hp: "HP",
  attack: "ATK",
  defense: "DEF",
  "special-attack": "SpA",
  "special-defense": "SpD",
  speed: "SPD",
};

const MAX_STAT = 255;
const TEAM_MAX_STAT = 255 * 6; // 1530

function clamp(n, min, max) {
  return Math.max(min, Math.min(max, n));
}

export function drawPokemonStats(canvasEl, pokemon) {
  if (!canvasEl) return;

  const ctx = canvasEl.getContext("2d");
  if (!ctx) return;

  // Clear
  ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);

  const statsArr = pokemon?.stats ?? [];
  if (!Array.isArray(statsArr) || statsArr.length === 0) return;

  // Layout
  const padding = 12;
  const rowH = 24;
  const barH = 12;
  const labelW = 52;
  const valueW = 36;

  const innerW = canvasEl.width - padding * 2;
  const barW = innerW - labelW - valueW - 10;

  // Too small to draw safely (prevents negative-width rects)
  if (barW <= 10) return;

  // Font
  ctx.font = "12px system-ui, -apple-system, Segoe UI, Roboto, Arial";
  ctx.textBaseline = "middle";
  ctx.fillStyle = "#111";

  statsArr.forEach((s, i) => {
    const statName = s.stat?.name;
    const base = s.base_stat ?? 0;
    const y = padding + i * rowH + rowH / 2;

    const label = STAT_LABELS[statName] ?? statName;
    const color = STAT_COLORS[statName] ?? "#999";

    // Label
    ctx.fillStyle = "#111";
    ctx.fillText(label, padding, y);

    // Bar background
    const barX = padding + labelW;
    const barY = y - barH / 2;

    ctx.fillStyle = "rgba(0,0,0,0.12)";
    ctx.fillRect(barX, barY, barW, barH);

    // Bar fill
    const ratio = clamp(base / MAX_STAT, 0, 1);
    ctx.fillStyle = color;
    ctx.fillRect(barX, barY, Math.round(barW * ratio), barH);

    // Value text
    ctx.fillStyle = "#111";
    const valueX = barX + barW + 8;
    ctx.fillText(String(base), valueX, y);
  });
}

export function drawTeamTotalsStats(canvasEl, totals) {
  if (!canvasEl) return;

  const ctx = canvasEl.getContext("2d");
  if (!ctx) return;

  ctx.clearRect(0, 0, canvasEl.width, canvasEl.height);

  const ORDER = [
    "hp",
    "attack",
    "defense",
    "special-attack",
    "special-defense",
    "speed",
  ];

  // Layout
  const padding = 12;
  const rowH = 24;
  const barH = 12;
  const labelW = 52;
  const valueW = 44;

  const innerW = canvasEl.width - padding * 2;
  const barW = innerW - labelW - valueW - 10;

  if (barW <= 10) return;

  ctx.font = "12px system-ui, -apple-system, Segoe UI, Roboto, Arial";
  ctx.textBaseline = "middle";

  ORDER.forEach((statName, i) => {
    const base = Number(totals?.[statName] ?? 0);
    const y = padding + i * rowH + rowH / 2;

    const label = STAT_LABELS[statName] ?? statName;
    const color = STAT_COLORS[statName] ?? "#999";

    // Label
    ctx.fillStyle = "#111";
    ctx.fillText(label, padding, y);

    // Bar background
    const barX = padding + labelW;
    const barY = y - barH / 2;

    ctx.fillStyle = "rgba(0,0,0,0.12)";
    ctx.fillRect(barX, barY, barW, barH);

    // Bar fill
    const ratio = clamp(base / TEAM_MAX_STAT, 0, 1);
    ctx.fillStyle = color;
    ctx.fillRect(barX, barY, Math.round(barW * ratio), barH);

    // Value
    ctx.fillStyle = "#111";
    const valueX = barX + barW + 8;
    ctx.fillText(String(base), valueX, y);
  });
}
