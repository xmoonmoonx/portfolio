---
status: working
owner: Kevin
last-reviewed: 2026-10-14
source-confidence: verified-locally
---

# VR-uitleenplanner, portfolio-demo

Lees eerst de [projecttoelichting](projecttoelichting.md) voor het probleem, mijn bijdrage en twee voorbeelden van testen en verbeteren.

Deze portfolioadaptatie bevat uitsluitend fictieve toestellen, personen, installaties, notities en reserveringen. De modelnamen van de headsets zijn echt; de apparaten en hun administratie zijn verzonnen.

De planner helpt een uitleenmedewerker een beschikbare VR-headset met de juiste toepassing te vinden. Hij combineert installaties, toestelstatus, uitleenvolgorde en reserveringen in een gekozen tijdvak. Zo hoeft de medewerker die informatie niet in losse lijsten te vergelijken.

Open [de demonstratie](vr-uitleenplanner-demo-v1.xlsx) in Microsoft 365 Excel met ondersteuning voor dynamische matrixformules. Kies op `Uitleenadvies` software en een tijdvak in de gele velden. De overige tabbladen tonen reserveringen, toestellen, installaties en uitleg.

## Fictieve gegevens

Er zijn negen toestellen, `DEMO-01` tot en met `DEMO-09`, met uiteenlopende beheerstatussen, beschikbaarheid en uitleenvolgorde. De vijf reserveringen gebruiken `Demolener A` tot en met `Demolener E` en `Demomedewerker`. Twee reserveringen vormen bewust een dubbele boeking.

`Interne VR-suite` heeft een eigen installatievlag. De modules `Kennismaking`, `Samenwerken` en `Besluitvorming` hebben elk een aparte kolom. Een geïnstalleerde suite of module bewijst niet dat andere modules aanwezig zijn. `Bewegingslab Demo`, `Atelier Demo` en `Ruimtereis Demo` zijn zelfstandige fictieve toepassingen. `onzeker` telt niet als geïnstalleerd.

## Genereren

Benodigd: Python 3.10 of nieuwer en de dependency in [requirements.txt](requirements.txt). De builder heeft geen template, inventarisbestand, account of verbinding met de stageomgeving nodig. Alle fictieve gegevens staan in het herkenbare configuratiegedeelte van [build-vr-demo.py](build-vr-demo.py).

Voer deze opdrachten uit in deze map:

```sh
python3 -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
.venv/bin/python build-vr-demo.py
```

Op Windows gebruik je `.venv\Scripts\python.exe` voor de laatste twee opdrachten. De routine-uitvoer heet `vr-uitleenplanner-demo.generated.xlsx`. De builder weigert bestaande bestanden te overschrijven. Sluit een eerdere export en kies een nieuwe uitvoernaam wanneer je opnieuw bouwt:

```sh
.venv/bin/python build-vr-demo.py --demo-date 2026-11-16 --output nieuwe-demo.generated.xlsx
```

`--demo-date` stuurt alle demonstratiedatums vanuit één instelling. Open het resultaat in Excel: de formules worden volledig meegeleverd en hoeven niet handmatig geplakt te worden. Python schrijft formules maar berekent ze zelf niet. Als jouw Excel-sessie op handmatige berekening staat, gebruik **Formules > Nu berekenen** of F9 na invoerwijzigingen. De versie `v1` is een bewuste, gecontroleerde portfoliosnapshot met opgeslagen Excel-resultaten; gewone builds blijven `.generated.xlsx`.

## Scenario's proberen

De begininstelling is **16 november 2026, 10:00 tot 12:00**. Gebruik voor onderstaande proeven steeds die datum. Dit vaste voorbeeld blijft ook maanden later bruikbaar.

| Proef | Verwacht resultaat |
| --- | --- |
| Kies `Interne VR-suite` | `DEMO-01`, `DEMO-03`, `DEMO-04`, `DEMO-05`, in deze volgorde. |
| Bekijk `DEMO-02` op Reserveringen | Twee actieve overlappende boekingen blokkeren dit toestel. Beide tonen `DUBBELE BOEKING`. |
| Bekijk `DEMO-03` en `DEMO-04` | De teruggebrachte en geannuleerde boekingen blokkeren niet, ook al overlappen hun tijden. |
| Bekijk `DEMO-05` | De actieve boeking van 14:00 tot 16:00 blokkeert het beginnende demotijdvak niet. |
| Kies `Interne VR-suite - Kennismaking` | Alleen `DEMO-01` en `DEMO-03`. De suite-vlag van `DEMO-04` is geen bewijs voor deze module. |
| Kies `Interne VR-suite - Besluitvorming` | Alleen `DEMO-05`, met de waarschuwing voor de laatste beschikbare headset. |
| Zet bij Besluitvorming het einde op 15:00 en daarna de start op 14:00 | Geen geschikte headset. Geen laatste-headsetwaarschuwing bij nul beschikbare toestellen. |
| Kies `Bewegingslab Demo`, herstel 10:00 tot 12:00 | Dezelfde vier beschikbare toestellen als bij de suite. |
| Kies `Ruimtereis Demo` | Geen geschikte headset; de onbekende installatie op `DEMO-09` telt niet als aanwezig. |
| Kies `Atelier Demo` | Alleen `DEMO-05`, zonder waarschuwing: `advies-meenemen` staat voor deze app op `nee`. |

Een lagere `uitleenvolgorde` gaat voor. Alleen `beschikbaar`, installatie `ja`, beheerstatus anders dan `planning-negeren` en geen actieve overlap geven advies. `gereserveerd` en `uitgeleend` blokkeren; `terug` en `geannuleerd` niet. Aansluitende tijdvakken overlappen niet. De suite-keuze kijkt naar de eigen suite-kolom, zonder modules samen te voegen.

## Herkomst en aanpassingen

Kevin stuurde het oorspronkelijke probleemoplossingsproces aan en werkte samen met Claude en Codex. AI schreef vrijwel alle code en voerde de Python-generator uit. Kevin verduidelijkte eisen, besprak oplossingen en controleerde het gedrag in Excel. De keuze voor de Python/Excel-werkwijze ontstond in die samenwerking.

Deze latere portfolioadaptatie is met Codex gemaakt. Als uitgangspunt is de latere templateversie met dynamisch uitleenadvies, afzonderlijke modules en dubbeleboekingscontrole gebruikt. De oudere end-to-end builder vertegenwoordigt een andere, minder complete architectuur. De werkkopie mist nog ingevoerde dynamische formules. Herbruikbare opmaak- en tabelcode komt uit de bijbehorende bootstrap; de demo genereert nu zelfstandig een volledig nieuw bestand.

Voor het portfolio zijn alle operationele gegevens vervangen, de datum configureerbaar gemaakt en de handleiding aangepast. Tabellen, dropdowns, validatie, conditionele opmaak, controlecellen en de installatiegerichte softwareweergave blijven behouden. De berekende weergaven zijn zonder wachtwoord beschermd; de gele invoervelden blijven bewerkbaar. De uitbreiding met een tweede advieslijst uit de bootstrap is niet toegevoegd: die staat nog niet in de gekozen opgeslagen template.

De handmatige formule-plakstap is vervangen door correct opgeslagen Excel-formules en metadata voor dynamische matrices. Dit verandert de uitleenregels niet. Eén afzonderlijke gedragswijziging is meegenomen: de opgeslagen template waarschuwde ook bij **nul** beschikbare headsets. De demo gebruikt de al aanwezige bootstrapcorrectie, waarschuwen bij **precies één**. Ook de al bestaande validatie van eindtijd na starttijd en de uitleg van de 24-uursperiode zijn meegenomen.

## Controles en grenzen

De verificatie omvat zelfstandig genereren in een schone tijdelijke Python-omgeving, Excel-herberekening, de bovenstaande scenario's, formulefouten, tabellen en validatie, visuele inspectie en controle van de inhoud en bestandsmetadata op achtergebleven brongegevens. De oorspronkelijke stagebestanden zijn niet gewijzigd.

De ingebouwde spreadsheet-previewengine bleek niet geschikt om deze dynamische tabelverwijzingen betrouwbaar door te rekenen. Daarom zijn native Excel-resultaten gebruikt voor de rekencontrole. Er is geen compatibiliteitsclaim voor LibreOffice, Google Sheets, oudere Excel-versies of Excel voor het web.

`nu-in-gebruik` blijft de werkelijke huidige klok gebruiken. Voor het vaste voorbeeld is het gekozen tijdvak op `Uitleenadvies` bepalend. Lege start en eind gebruiken de huidige tijd; alleen een ingevulde start betekent de volgende 24 uur.

Dit blijft een spreadsheetdemonstratie, geen gelijktijdig boekingssysteem. De waarschuwing signaleert dubbele boekingen maar verhindert ze niet. Plakken kan Excel-validatie omzeilen. Gebruik de voorbereide reserveringsregels tot rij 204; breid daarna de tabel, formules en validatie samen uit. Headsets moeten in beide brontabellen staan en appnamen moeten exact overeenkomen. Zie `Documentatie` in het workbook.
