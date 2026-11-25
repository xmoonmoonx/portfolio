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

- **VR-uitleenplanner:** [persoonlijke projecttoelichting, concept](vr-uitleenplanner/projecttoelichting.md)
  en [demo, gebruik en technische toelichting](vr-uitleenplanner/README.md).
  Het concept beschrijft het uitleenprobleem, de keuze voor Excel, Kevins bijdrage en
  twee voorbeelden van testen en verbeteren. Claude en Codex verzorgden vrijwel alle
  code en het uitvoeren van de generator; Kevin bepaalde en controleerde het gewenste
  gedrag. De portfolioadaptatie bevat fictieve operationele gegevens en beide
  advieslijsten uit het oorspronkelijke project, inclusief uitsluitingsredenen.
- **BlazePods, eerste handleiding:** [leeswijzer bij beide versies](handleidingen/blazepods/README.md).
  De [latere Teams-PDF](handleidingen/blazepods/teamsversie_Blazepod_handleiding.pdf)
  is het hoofdvoorbeeld; de [eerdere lokale PDF](handleidingen/blazepods/Blazepod_handleiding.pdf)
  blijft beschikbaar als vergelijking. De latere export heeft een compactere opmaak en
  drie activiteitssuggesties in plaats van een TODO. Volgens Kevins herinnering is het
  Word-document via Teams verder bewerkt vanwege lokale problemen met tekstomloop.
  Beide PDF's missen een expliciete route om verbinden over te slaan als de juiste
  pods al verbonden zijn. Elze signaleerde dat studenten die stappen onnodig herhaalden.
  De [Markdown-werkversie](handleidingen/blazepods/blazepod_draft.md) en het
  [geannoteerde schermbeeld](handleidingen/blazepods/blazepod%20ui%20annotated.png)
  blijven als aanvullend materiaal beschikbaar. De twee ruwe Markdown-fragmenten
  blijven buiten de selectie in `_review/`.
- **Open Brush:** [toelichting op praktijktests en overdracht](handleidingen/open-brush/README.md),
  [PDF](handleidingen/open-brush/tilt-brush-open-brush-handleiding-v1.pdf) en
  [oorspronkelijke projectnotities](handleidingen/open-brush/project-notities.md).
  De notities leggen lokale controles van 3 en 6 juli vast. Kevin leverde de handleiding
  aan Elze en verwerkte ontvangen feedback; hij had geen volledig zicht op eventuele
  vervolgtests met studenten of stagiairs. Open reviewpunten zijn daarom een stand van
  zijn registratie, geen bewijs dat die controles nooit plaatsvonden. De toelichting
  helpt ook oudere conceptmeldingen van latere testbevindingen te onderscheiden.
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
| VR-uitleenplanner | [Concept aanwezig](vr-uitleenplanner/projecttoelichting.md), opgesteld op 2026-11-11. Nog persoonlijk nalopen en formuleren. De technische gebruiksuitleg bestaat al. |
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
  blazepods/
    README.md
    Blazepod_handleiding.pdf
    teamsversie_Blazepod_handleiding.pdf
    blazepod_draft.md
    blazepod ui annotated.png
  open-brush/
    README.md
    project-notities.md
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
    blazepod_rant.md
    blazepod.md
    Blazepod_handleiding.docx
  open-brush/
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

`_review/` bevat na het overbrengen van de skill, de twee BlazePods-PDF's en de Open Brush-notities nog 5 bestanden en wordt uitsluitend onder `Stage Zuyd/` door de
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
