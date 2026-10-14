// js/state/i18nStore.js

import { publish } from "../events/bus.js";
import {
  DEFAULT_LANGUAGE,
  LANGUAGE_STORAGE_KEY,
  SUPPORTED_LANGUAGES,
} from "../config/i18n.js";

const supported = new Set(SUPPORTED_LANGUAGES.map((l) => l.code));

const state = {
  language: DEFAULT_LANGUAGE,
};

export function getLanguage() {
  return state.language;
}

export function initLanguageFromStorage() {
  const stored = localStorage.getItem(LANGUAGE_STORAGE_KEY);
  if (stored && supported.has(stored)) {
    state.language = stored;
  }
  publish("i18n:changed", { language: state.language });
}

export function setLanguage(language) {
  if (!supported.has(language)) return;
  if (state.language === language) return;

  state.language = language;
  localStorage.setItem(LANGUAGE_STORAGE_KEY, language);
  publish("i18n:changed", { language });
}