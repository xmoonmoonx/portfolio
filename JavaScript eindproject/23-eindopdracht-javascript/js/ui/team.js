// js/ui/team.js

/**
 * TEAM UI
 * -------
 * Renders the team in both desktop strip and mobile sheet.
 * Also renders derived visuals: totals canvas and unique type badges.
 *
 * Inputs (events):
 * - team:changed ({ team })
 * - team:error ({ code })
 *
 * Outputs (store calls):
 * - removeFromTeam(instanceId)
 * - updateNickname(instanceId, nickname)
 *
 * Does NOT:
 * - persist data (teamStore owns localStorage)
 * - fetch from the API
 *
 * If something breaks:
 * - team not appearing -> check element IDs in index.html + renderTeamStrip wiring
 * - remove/nickname not working -> check teamStore methods + instanceId values
 * - totals/types wrong -> check stored member.stats/member.types shape
 */

import { removeFromTeam, updateNickname } from "../state/teamStore.js";
import { drawTeamTotalsStats } from "./statsCanvas.js";
import { TYPE_COLORS } from "../config/ui.js";
import { SPRITES_BASE } from "../config/api.js";
import { t } from "../i18n/i18n.js";

const STAT_ORDER = [
  "hp",
  "attack",
  "defense",
  "special-attack",
  "special-defense",
  "speed",
];

function sumTeamStats(team) {
  const totals = Object.fromEntries(STAT_ORDER.map((k) => [k, 0]));
  for (const member of team) {
    for (const s of member.stats ?? []) {
      if (totals[s.name] != null) totals[s.name] += Number(s.value) || 0;
    }
  }
  return totals;
}

function spriteUrlById(id, isShiny) {
  return isShiny
    ? `${SPRITES_BASE}/shiny/${id}.png`
    : `${SPRITES_BASE}/${id}.png`;
}

export function renderTeamStrip({ team }) {
  renderTeam({ team, listId: "team-list", totalsId: "team-totals" });
  renderTeam({
    team,
    listId: "team-sheet-list",
    totalsId: "team-sheet-totals",
  });
}

function renderTeam({ team, listId, totalsId }) {
  const listEl = document.getElementById(listId);
  const totalsEl = document.getElementById(totalsId);
  if (!listEl || !totalsEl) return;

  listEl.textContent = "";

  for (const member of team) {
    const item = document.createElement("div");
    item.className = "team-member";

    if (member.primaryType && TYPE_COLORS[member.primaryType]) {
      const c = TYPE_COLORS[member.primaryType];
      item.style.borderColor = c;
      item.style.background = `color-mix(in srgb, ${c} 18%, white)`;
    }

    const img = document.createElement("img");
    img.src = spriteUrlById(member.pokemonId, member.isShiny);
    img.alt = "";
    img.width = 48;
    img.height = 48;
    img.onerror = () => {
      if (img.dataset.fallbackApplied === "1") return;
      img.dataset.fallbackApplied = "1";
      img.src = "images/placeholder-unown.png";
    };

    const name = document.createElement("span");
    name.className = "team-name";
    name.textContent = member.nickname;

    name.addEventListener("click", () => {
      const input = document.createElement("input");
      input.className = "team-name-input";
      input.type = "text";
      input.value = member.nickname;

      item.replaceChild(input, name);
      input.focus();
      input.select();

      const commit = () => {
        const next = input.value.trim();
        if (next) updateNickname(member.instanceId, next);
        if (!next) item.replaceChild(name, input);
      };

      const cancel = () => {
        item.replaceChild(name, input);
      };

      input.addEventListener("blur", commit);
      input.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
          e.preventDefault();
          commit();
        }
        if (e.key === "Escape") {
          e.preventDefault();
          cancel();
        }
      });
    });

    const removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.textContent = "✕";
    removeBtn.title = t("team.removeTitle");
    removeBtn.addEventListener("click", () => {
      if (confirm(t("team.confirmRemove"))) {
        removeFromTeam(member.instanceId);
      }
    });

    item.append(img, name, removeBtn);
    listEl.appendChild(item);
  }

  totalsEl.textContent = "";

  const wrap = document.createElement("div");
  wrap.className = "team-totals-wrap";

  const canvas = document.createElement("canvas");
  canvas.width = 360;
  canvas.height = 180;
  wrap.appendChild(canvas);

  const typesEl = document.createElement("div");
  typesEl.className = "team-types";
  wrap.appendChild(typesEl);

  totalsEl.appendChild(wrap);

  drawTeamTotalsStats(canvas, sumTeamStats(team));

  const uniqueTypes = new Set();
  for (const member of team) {
    for (const typeName of member.types ?? []) uniqueTypes.add(typeName);
  }

  [...uniqueTypes].sort().forEach((typeName) => {
    const badge = document.createElement("span");
    badge.className = "type-badge";
    badge.textContent = typeName;
    badge.style.backgroundColor = TYPE_COLORS[typeName] ?? "#999";
    badge.style.color = "#000";
    typesEl.appendChild(badge);
  });
}

export function renderTeamError({ code }) {
  if (code === "TEAM_FULL") {
    alert(t("team.full"));
  }
}
