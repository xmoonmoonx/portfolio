// js/i18n/i18n.js

import {
  DEFAULT_LANGUAGE,
  FALLBACK_LANGUAGE,
  I18N_DEV_WARNINGS,
} from "../config/i18n.js";

const cache = new Map(); // lang -> dict
let currentLanguage = DEFAULT_LANGUAGE;

async function loadLocale(lang) {
  if (cache.has(lang)) return cache.get(lang);

  // Relative to this module: ./locales/<lang>.json
  const url = new URL(`./locales/${lang}.json`, import.meta.url);

  const res = await fetch(url);
  if (!res.ok) throw new Error(`Failed to load locale: ${lang}`);
  const dict = await res.json();

  cache.set(lang, dict);
  return dict;
}

export async function setI18nLanguage(lang) {
  currentLanguage = lang;

  // Ensure current + fallback are available.
  await Promise.allSettled([loadLocale(lang), loadLocale(FALLBACK_LANGUAGE)]);

  // Keep <html lang="..."> in sync (nice-to-have)
  document.documentElement.lang = lang;
}

export function getI18nLanguage() {
  return currentLanguage;
}

/**
 * Applies translations for elements like:
 *   <button data-i18n="team.manage">...</button>
 */
export function applyTranslations(root = document) {
  const nodes = root.querySelectorAll("[data-i18n]");
  for (const el of nodes) {
    const key = el.getAttribute("data-i18n");
    if (!key) continue;
    el.textContent = t(key);
  }
}

export function t(key, vars = null) {
  const dict = cache.get(currentLanguage);
  let str = dict && key in dict ? dict[key] : null;

  if (str == null) {
    const fallback = cache.get(FALLBACK_LANGUAGE);
    str = fallback && key in fallback ? fallback[key] : null;
  }

  if (str == null) {
    
    if (I18N_DEV_WARNINGS) console.warn(`[i18n] Missing key: ${key}`);
    return key;
  }

  if (!vars) return str;

  // Minimal {placeholder} replacement
  return str.replace(/\{(\w+)\}/g, (_, name) => {
    const v = vars[name];
    return v == null ? "" : String(v);
  });
}