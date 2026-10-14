// js/ui/languageSelector.js

import { SUPPORTED_LANGUAGES } from "../config/i18n.js";
import { getLanguage, setLanguage } from "../state/i18nStore.js";

export function initLanguageSelector() {
  const select = document.getElementById("language-select");
  if (!select) return;

  // Ensure options match config (and remain untranslated labels like EN/FR/DE/JA/ES)
  select.textContent = "";
  for (const lang of SUPPORTED_LANGUAGES) {
    const opt = document.createElement("option");
    opt.value = lang.code;
    opt.textContent = lang.label; // must NOT be translated
    select.appendChild(opt);
  }

  select.value = getLanguage();

  select.addEventListener("change", () => {
    setLanguage(select.value);
  });
}

export function syncLanguageSelector() {
  const select = document.getElementById("language-select");
  if (!select) return;
  select.value = getLanguage();
}