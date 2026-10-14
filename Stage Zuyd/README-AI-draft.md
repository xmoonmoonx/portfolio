---
status: draft
owner: Kevin
last-reviewed: 2026-10-14
source-confidence: unverified
---

# Stage Zuyd: portfolioselectie in voorbereiding

AI-concept voor een latere toelichting in Kevins eigen woorden. Deze selectie is nog
niet vrijgegeven voor publicatie. De bronbestanden zijn op 2026-10-14 ongewijzigd
gekopieerd; hun oorspronkelijke status blijft gelden. Toestemming voor institutioneel
materiaal, beeldgebruik en huisstijl moet nog worden vastgesteld.

Volgens Kevin leerde hij de voor hem onbekende apparaten kennen met fabrikantbronnen
en eigen praktijktests. Samen met AI werkte hij aan instructies voor niet-technische
zorgstudenten. AI droeg bij aan conceptteksten en uitwerking. Elze verzorgde begeleiding
en gebruikersfeedback. Die bijdragen maken de hele verzameling niet tot uitsluitend
door Kevin geschreven of gecontroleerd werk.

## Voorbeelden

- **BlazePods, eerste handleiding:** [Markdown-werkversie](handleidingen/blazepods/blazepod_draft.md)
  en [geannoteerd schermbeeld](handleidingen/blazepods/blazepod%20ui%20annotated.png).
  Volgens Kevin merkte Elze op dat studenten de verbindingsstappen herhaalden terwijl
  iPad en pods al verbonden waren; Kevin had beperkt rechtstreeks studentencontact.
  Of een versie deze feedback volledig verwerkt, staat nog open. Markdown en beide
  PDF-varianten zijn niet als gelijk of chronologisch geordend aangemerkt. De
  Markdown bevat werknotities in commentaar. `Blazepod_handleiding.pdf` staat afwijkend
  van de aangevraagde indeling in `_review/blazepods/`: pagina 2 bevat nog een zichtbare
  TODO voor drie activiteitssuggesties. Er is geen definitieve versie gekozen.
- **Open Brush, kandidaat voor de latere vergelijking:** [Markdown](handleidingen/open-brush/tilt-brush-open-brush-handleiding.md)
  en [v1-PDF](handleidingen/open-brush/tilt-brush-open-brush-handleiding-v1.pdf), met beide
  bijbehorende screenshots. De projectnotities van 2026-07-06 registreren de hoofdroute
  en bediening als lokaal geverifieerd. Review door Elze en een frisse-ogen-test stonden
  nog open; dit is dus geen volledig goedgekeurde handleiding. Oudere conceptmeldingen
  in de notities moeten naast de latere, gedateerde testbevindingen worden gelezen.
- **PLEO:** [oorspronkelijk concept](handleidingen/pleo/pleo-handleiding.md).
  **Ongeverifieerd AI-concept, geen gebruiksklare handleiding.** De projectnotities
  vermelden een AI-concept zonder inhoudelijke controle per apparaat door Kevin.
  Of Kevin de tekst letterlijk onaangeraakt heeft gelaten, moet nog worden bevestigd.

## Werkwijze

[DEV_SOP.md](werkwijze/DEV_SOP.md) beschrijft algemene samenwerkingsprincipes voor
mensen, AI en de projecteigenaar. De schrijfinstructies met vier referentiebestanden
staan in `_review/schrijf-zorgtechnologie-handleidingen/`. Ze ondersteunen een latere
toelichting op het omzetten van ervaring en voorkeuren in herbruikbare AI-instructies.
Interne paden en benoemde reviewverantwoordelijkheden vragen nog om aanpassing.
Deze kopieën zijn portfolioartefacten, geen nieuwe werkinstructies voor deze repository.

## Bestanden en herkomst

Bron: repository `Internship-TS`. Alle bestandsnamen en inhoud zijn behouden.
Onderstaande bronmappen verklaren de herkomst van de volledige bestandslijst:

| Bestemming in deze selectie | Bronpad in Internship-TS |
|---|---|
| `handleidingen/blazepods/` en `_review/blazepods/` | `blazepods/` |
| `handleidingen/open-brush/` en `_review/open-brush/` | `gebruikershandleidingen/vr-handleidingen/tilt-brush-open-brush/` |
| `handleidingen/pleo/` en `_review/pleo/` | `gebruikershandleidingen/pleo/` |
| `werkwijze/DEV_SOP.md` | `DEV_SOP.md` |
| `_review/schrijf-zorgtechnologie-handleidingen/` | `gebruikershandleidingen/schrijf-zorgtechnologie-handleidingen/` |

```text
handleidingen/
  blazepods/
    blazepod_draft.md
    blazepod ui annotated.png
  open-brush/
    tilt-brush-open-brush-handleiding.md
    tilt-brush-open-brush-handleiding-v1.pdf
    screenshots/
      startmenu-uitsnede.jpg
      palet-en-menu-uitsnede.jpg
  pleo/
    pleo-handleiding.md
werkwijze/
  DEV_SOP.md
_review/
  blazepods/
    Blazepod_handleiding.pdf
    blazepod_rant.md
    blazepod.md
    Blazepod_handleiding.docx
    teamsversie_Blazepod_handleiding.pdf
  open-brush/
    project-notities.md
    tilt-brush-open-brush-handleiding-v1.docx
  pleo/
    project-notities.md
  schrijf-zorgtechnologie-handleidingen/
    SKILL.md
    references/
      schrijfstijl.md
      inclusieve-clienttaal.md
      qr-infokaarten.md
      tooling.md
```

## Controle en resterende voorbereiding

Alle 21 kopieën zijn met SHA-256 vergeleken met de bronnen; de broninhoud is gelijk
gebleven. Beide Markdown-afbeeldingslinks van Open Brush verwijzen naar de meegekopieerde
screenshots. De drie PDF's, samen vijf pagina's, en de drie losse afbeeldingen zijn
visueel bekeken. Daarbij zijn geen zichtbare persoonsgegevens of interne accountgegevens
aangetroffen. Dit is geen volledige controle van metadata of verborgen inhoud.

`_review/` bevat 13 bestanden en wordt uitsluitend onder `Stage Zuyd/` door de
portfolio-`.gitignore` uitgesloten. Deze lokale werkmap komt niet mee in een gewone
Git-checkout en is niet bedoeld voor publicatie. Negeerregels verwijderen geen bestanden
uit een handmatig gekopieerde map of ZIP.

Nog nodig: de BlazePods-versies en feedbackverwerking vergelijken, PLEO's bewerkingsgeschiedenis
bevestigen, de vergelijking in eigen woorden toelichten en toestemming, bronvermelding,
metadata en eventuele verborgen inhoud controleren vóór delen. Ook de galerijbeelden in
de Open Brush-screenshot vragen aandacht bij de beoordeling van beeldrechten.

Niet meegenomen: de reserveringsgids, VR-werkboeken en bouwscripts, Virtualizer-pakketten,
contextbestanden, inbox, logs, algemene TODO, fabrikantcollecties, institutionele sjablonen,
handleidingen van collega's en de publicatie-audit.
