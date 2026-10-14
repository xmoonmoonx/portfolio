---
status: draft
owner: Kevin
last-reviewed: 2026-10-14
source-confidence: unverified
---

# Stage Zuyd: portfolioselectie in voorbereiding

AI-concept voor een latere toelichting in Kevins eigen woorden. Deze selectie is nog
niet vrijgegeven voor publicatie. De meeste gekozen voorbeelden zijn aanwezig; de
volgende stap is vooral de begeleidende uitleg schrijven. De handleidingen en
DEV_SOP zijn op 2026-10-14 ongewijzigd gekopieerd; hun oorspronkelijke
status blijft gelden. De schrijfinstructies zijn daarna aangepast voor zelfstandig
gebruik in de portfolio. De VR-uitleenplanner is een afzonderlijke portfolioadaptatie
met fictieve gegevens. Toestemming voor institutioneel
materiaal, beeldgebruik en huisstijl moet nog worden vastgesteld.

Volgens Kevin leerde hij de voor hem onbekende apparaten kennen met fabrikantbronnen
en eigen praktijktests. Samen met AI werkte hij aan instructies voor niet-technische
zorgstudenten. AI droeg bij aan conceptteksten en uitwerking. Elze verzorgde begeleiding
en gebruikersfeedback. Die bijdragen maken de hele verzameling niet tot uitsluitend
door Kevin geschreven of gecontroleerd werk.

## Voorbeelden

- **VR-uitleenplanner:** [demo, gebruik en technische toelichting](vr-uitleenplanner/README.md).
  Het Excel-bestand en de zelfstandige Python-builder zijn aanwezig. Volgens de
  bijbehorende documentatie bevat de demo fictieve operationele gegevens en zijn de
  scenario's in Excel gecontroleerd. Kevin stuurde het oorspronkelijke probleem aan;
  Claude koos en implementeerde de Python/Excel-werkwijze. De portfolioadaptatie is met
  Codex gemaakt. De nog te schrijven persoonlijke toelichting kan vooral gaan over
  het uitleenprobleem, eisen, afwegingen en controle van de aanbevelingen.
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
  Een interne handoff dateert de Codex-batch met PLEO op 2026-06-12; de exacte
  modelnaam ontbreekt. Handleiding en projectnotities zijn ongewijzigd sinds hun
  eerste Git-versie. Bewerking vóór die eerste versie is daarmee niet uitgesloten.

## Werkwijze

[DEV_SOP.md](werkwijze/DEV_SOP.md) beschrijft algemene samenwerkingsprincipes voor
mensen, AI en de projecteigenaar. De [uitleg over de schrijfinstructies](werkwijze/handleidingen-werkwijze.md)
verbindt de werkwijze met de handleidingen en geeft de herkomst en beperkingen aan.
De [skill met vier referentiebestanden](werkwijze/schrijf-zorgtechnologie-handleidingen/SKILL.md)
staat nu buiten `_review/`. Interne afhankelijkheden zijn aangepast; de oorspronkelijke
stageskill blijft ongewijzigd. Deze portfolioartefacten zijn geen nieuwe
werkinstructies voor de rest van deze repository.

## Nog te schrijven in eigen woorden

De bestanden bieden al voorbeelden; de begeleidende teksten moeten duidelijk maken
wat Kevin ermee wilde bereiken en welke bijdrage hij zelf leverde. Voorgestelde teksten:

| Toelichting | Wat de lezer eruit moet kunnen halen |
|---|---|
| VR-uitleenplanner | Het oorspronkelijke probleem, de eisen aan beschikbaarheid en uitleenvolgorde, en één concreet voorbeeld van een aanbeveling of blokkade. Onderscheid de oorspronkelijke stageaanpak van de latere portfolioadaptatie. De technische gebruiksuitleg bestaat al. |
| Handleidingen vergelijken | Wat bij BlazePods nog lastig bleek, welke lokale controles en redactionele keuzes bij Open Brush zijn vastgelegd en wat bij PLEO nog niet gecontroleerd is. Dit zijn verschillende apparaten en teksten, geen voor-en-na-versies van één handleiding. |
| Samenwerken en instructies hergebruiken | Waarom afspraken en schrijfvoorkeuren werden vastgelegd, hoe daaruit de herbruikbare schrijfinstructies ontstonden en waarom de gegenereerde concepten daarna nog lokale controle nodig hadden. |

Begin per tekst met het probleem en kies enkele concrete voorbeelden uit de aanwezige
bestanden. Beschrijf eigen keuzes en controles, AI-uitwerking en feedback van Elze
afzonderlijk. Koppel aantoonbare stappen aan het materiaal; benoem herinneringen en
open vragen als zodanig. Deze index kan daarna worden ingekort tot een leeswijzer.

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

Daarnaast bevat `vr-uitleenplanner/` vier bestanden van de portfolioadaptatie. De
[eigen README](vr-uitleenplanner/README.md) beschrijft de herkomst, wijzigingen en
controles daarvan. Dit zijn geen ongewijzigde kopieën van de operationele werkboeken.

```text
vr-uitleenplanner/
  README.md
  vr-uitleenplanner-demo-v1.xlsx
  build-vr-demo.py
  requirements.txt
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
```

## Controle en resterende voorbereiding

Bij de kopieerronde op 2026-10-14 zijn alle 21 kopieën met SHA-256 vergeleken met de
bronnen; de broninhoud was daarbij gelijk gebleven. Beide Markdown-afbeeldingslinks van Open Brush verwijzen naar de meegekopieerde
screenshots. De drie PDF's, samen vijf pagina's, en de drie losse afbeeldingen zijn
visueel bekeken. Daarbij zijn geen zichtbare persoonsgegevens of interne accountgegevens
aangetroffen. Dit is geen volledige controle van metadata of verborgen inhoud.

`_review/` bevat na het overbrengen van de skill nog 8 bestanden en wordt uitsluitend onder `Stage Zuyd/` door de
portfolio-`.gitignore` uitgesloten. Deze lokale werkmap komt niet mee in een gewone
Git-checkout en is niet bedoeld voor publicatie. Negeerregels verwijderen geen bestanden
uit een handmatig gekopieerde map of ZIP.

Naast het schrijfwerk blijft nodig: de BlazePods-versies en feedbackverwerking vergelijken,
toestemming, bronvermelding,
metadata en eventuele verborgen inhoud controleren vóór delen. Ook de galerijbeelden in
de Open Brush-screenshot vragen aandacht bij de beoordeling van beeldrechten.

Niet meegenomen: de reserveringsgids, oorspronkelijke operationele VR-werkboeken en
bouwscripts, Virtualizer-pakketten,
contextbestanden, inbox, logs, algemene TODO, fabrikantcollecties, institutionele sjablonen,
handleidingen van collega's en de publicatie-audit.
