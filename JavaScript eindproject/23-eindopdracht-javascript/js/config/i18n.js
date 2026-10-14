// js/config/i18n.js

/**
 * I18N CONFIG
 * -----------
 * Language configuration and defaults.
 */

export const SUPPORTED_LANGUAGES = [
  { code: "en", label: "EN" },
  { code: "fr", label: "FR" },
  { code: "de", label: "DE" },
  { code: "es", label: "ES" },
  { code: "ja", label: "JA" },
];

export const DEFAULT_LANGUAGE = "en";
export const FALLBACK_LANGUAGE = "en";

// Optional: dev-only warnings when keys are missing
export const I18N_DEV_WARNINGS = true;

// Optional: persistence key
export const LANGUAGE_STORAGE_KEY = "pokedex.lang.v1";
