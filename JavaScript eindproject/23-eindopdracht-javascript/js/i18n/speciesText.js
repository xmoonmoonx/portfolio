// js/i18n/speciesText.js

import { getI18nLanguage } from "./i18n.js";

/**
 * Pick the best localized entry from an array with `.language.name`
 * according to project rules.
 */
export function pickByLanguage(entries) {
  if (!Array.isArray(entries)) return null;

  const lang = getI18nLanguage();

  // Japanese special-case: strict fallback order
  if (lang === "ja") {
    return (
      entries.find((e) => e.language?.name === "ja-Hrkt") ||
      entries.find((e) => e.language?.name === "ja") ||
      entries.find((e) => e.language?.name === "en") ||
      null
    );
  }

  // Normal case: exact match → English fallback
  return (
    entries.find((e) => e.language?.name === lang) ||
    entries.find((e) => e.language?.name === "en") ||
    null
  );
}