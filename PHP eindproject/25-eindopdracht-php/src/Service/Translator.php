<?php
declare(strict_types=1);

/*
@HEADER_START
Module: src/Service/Translator.php
Role: i18n translation service

Purpose:
- Provides translated UI strings based on current locale
- Falls back to English when a key is missing in the active locale

Primary responsibilities:
- t() — translate a key with optional parameter substitution
- setLocale() — switch active language at runtime
- Load translation arrays from PHP files in translations/

Inputs:
- Translation files — filesystem — translations/{locale}.php

Outputs:
- Translated strings consumed by Twig templates via t() function

Side effects:
- None

Dependencies:
- Internal: None
- External: None
@HEADER_END
*/

namespace App\Service;

class Translator
{
    private array $messages = [];
    private string $locale;
    private string $fallback = 'en';

    public function __construct(
        private string $translationsPath,
        string $locale = 'en',
    ) {
        $this->locale = $locale;
        $this->loadLocale($this->fallback);
        if ($locale !== $this->fallback) {
            $this->loadLocale($locale);
        }
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
        $this->loadLocale($locale);
    }

    /**
     * Translate a key, with optional parameter replacement.
     *
     * Parameters use %name% syntax:
     *   $translator->t('footer.copyright', ['year' => '2026'])
     *   → "© 2026 Kevin van Dijk"
     */
    public function t(string $key, array $params = []): string
    {
        $message = $this->messages[$this->locale][$key]
            ?? $this->messages[$this->fallback][$key]
            ?? $key;

        foreach ($params as $name => $value) {
            $message = str_replace('%' . $name . '%', (string) $value, $message);
        }

        return $message;
    }

    private function loadLocale(string $locale): void
    {
        if (isset($this->messages[$locale])) {
            return;
        }

        $file = $this->translationsPath . '/' . $locale . '.php';
        if (is_file($file)) {
            $this->messages[$locale] = require $file;
        } else {
            $this->messages[$locale] = [];
        }
    }
}
