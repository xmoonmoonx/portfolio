---
status: draft
owner: Kevin
last-reviewed: 2026-11-25
source-confidence: unverified
---

# Selectiegeschiedenis en resterende voorbereiding

## Bestanden en herkomst

Bij de eerste selectie zijn 21 bestanden ongewijzigd gekopieerd uit `Internship-TS`.
Daarvan zijn de vijf skillbestanden vervolgens naar `werkwijze/` overgebracht; vier
zijn aangepast en de inclusieve-taalreferentie bleef inhoudelijk gelijk. Onderstaande
bronmappen verklaren de herkomst:

| Bestemming in deze selectie | Bronpad in Internship-TS |
|---|---|
| `handleidingen/blazepods/` en `_review/blazepods/` | `blazepods/` |
| `handleidingen/open-brush/` en `_review/open-brush/` | `gebruikershandleidingen/vr-handleidingen/tilt-brush-open-brush/` |
| `handleidingen/pleo/` en `_review/pleo/` | `gebruikershandleidingen/pleo/` |
| `werkwijze/DEV_SOP.md` | `DEV_SOP.md` |
| `werkwijze/schrijf-zorgtechnologie-handleidingen/` (adaptatie) | `gebruikershandleidingen/schrijf-zorgtechnologie-handleidingen/` |

Daarnaast bevat `vr-uitleenplanner/` de vier oorspronkelijke bestanden van de portfolioadaptatie en een nieuwe concepttoelichting. De
[eigen README](vr-uitleenplanner/README.md) beschrijft de herkomst, wijzigingen en
controles daarvan. Dit zijn geen ongewijzigde kopieën van de operationele werkboeken.

```text
vr-uitleenplanner/
  projecttoelichting.md
  README.md
  vr-uitleenplanner-demo-v2.xlsx
  build-vr-demo.py
  requirements.txt
handleidingen/
  README-ai-generated-needs-kevin-review.md
  blazepods/
    README-ai-generated-needs-kevin-review.md
    Blazepod_handleiding.pdf
    teamsversie_Blazepod_handleiding.pdf
    blazepod_draft.md
    blazepod ui annotated.png
  open-brush/
    README-ai-generated-needs-kevin-review.md
    project-notities.md
    tilt-brush-open-brush-handleiding.md
    tilt-brush-open-brush-handleiding-v1.pdf
    screenshots/
      startmenu-uitsnede.jpg
      palet-en-menu-uitsnede.jpg
  pleo/
    README-ai-generated-needs-kevin-review.md
    project-notities.md
    pleo-handleiding.md
werkwijze/
  DEV_SOP.md
  handleidingen-werkwijze.md
  schrijf-zorgtechnologie-handleidingen/
    SKILL.md
    references/
      schrijfstijl.md
      inclusieve-clienttaal.md
      qr-infokaarten.md
      tooling.md
_review/
  blazepods/
    blazepod_rant.md
    blazepod.md
    Blazepod_handleiding.docx
  open-brush/
    tilt-brush-open-brush-handleiding-v1.docx
```

## Controle en resterende voorbereiding

Bij de kopieerronde op 2026-10-14 zijn alle 21 kopieën met SHA-256 vergeleken met de
bronnen; de broninhoud was daarbij gelijk gebleven. Beide Markdown-afbeeldingslinks van Open Brush verwijzen naar de meegekopieerde
screenshots. De drie PDF's, samen vijf pagina's, en de drie losse afbeeldingen zijn
visueel bekeken. Daarbij zijn geen zichtbare persoonsgegevens of interne accountgegevens
aangetroffen. Dit is geen volledige controle van metadata of verborgen inhoud.

`_review/` bevat na het overbrengen van de skill, de twee BlazePods-PDF's en de Open Brush- en PLEO-notities nog 4 bestanden en wordt uitsluitend onder `Stage Zuyd/` door de
portfolio-`.gitignore` uitgesloten. Deze lokale werkmap komt niet mee in een gewone
Git-checkout en is niet bedoeld voor publicatie. Negeerregels verwijderen geen bestanden
uit een handmatig gekopieerde map of ZIP.

De BlazePods-versies zijn op 2026-11-11 vergeleken; beide PDF's zijn ongewijzigd naar
de selectie verplaatst. Naast het schrijfwerk blijft nodig: toestemming, bronvermelding,
metadata en eventuele verborgen inhoud controleren vóór delen. Ook de galerijbeelden in
de Open Brush-screenshot vragen aandacht bij de beoordeling van beeldrechten.

Niet meegenomen: de reserveringsgids, oorspronkelijke operationele VR-werkboeken en
bouwscripts, Virtualizer-pakketten,
contextbestanden, inbox, logs, algemene TODO, fabrikantcollecties, institutionele sjablonen,
handleidingen van collega's en de publicatie-audit.

Op 2026-11-25 zijn de Open Brush- en PLEO-notities ongewijzigd uit `_review/`
overgebracht naar hun handleidingmappen. Begeleidende teksten en een vergelijking
zijn toegevoegd. De oorspronkelijke stagebestanden zijn niet aangepast.
