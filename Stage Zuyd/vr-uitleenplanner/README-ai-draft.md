---
status: working
owner: Kevin
last-reviewed: 2026-11-11
source-confidence: verified-locally
---

# VR-uitleenplanner, portfolio-demo v2

Lees eerst de [projecttoelichting](projecttoelichting-ai-draft.md) voor het probleem, mijn bijdrage en twee voorbeelden van testen en verbeteren.

Deze portfolioadaptatie bevat uitsluitend fictieve toestellen, installaties, personen en reserveringen. De hardwaremodelnamen zijn echt. De planner combineert software, toestelstatus, uitleenvolgorde en reserveringen om een passende headset te vinden.

Open [de demonstratie](vr-uitleenplanner-demo-v2.xlsx) in Microsoft 365 Excel met dynamische matrixformules. Kies software en tijdvak in de gele velden op Uitleenadvies. Links staan geschikte toestellen, rechts toestellen die dezelfde software hebben maar niet beschikbaar zijn, met de reden. Beide lijsten blijven zichtbaar, ook als links geen toestel beschikbaar is. Installatie `onzeker` verschijnt in geen van beide lijsten.

## Fictieve gegevens

Er zijn 25 headsetvermeldingen, 31 toepassingen en 150 bevestigde installaties. Twee codes zijn gereserveerd voor toestellen die nog niet zijn toegevoegd; één toestel heeft uitsluitend onbekende installaties. Elf in-mdm-toestellen delen hetzelfde pakket van vijf apps. Andere toestellen hebben een eigen selectie van apps. Sterrenspeurtocht Demo staat op 17 toestellen; Tekenruimte Demo en Virtuele Markt Demo elk op 10. Deze populaire apps vormen herkenbare gedeelde blokken, ook rechts in Installaties. De latere oorspronkelijke bootstrap heeft 25 records, 31 toepassingen en 139 bevestigde installaties.

Interne VR-suite heeft een eigen kolom op Installaties en zes afzonderlijk bijgehouden modules. Een geïnstalleerde suite of module bewijst niet dat andere modules aanwezig zijn. De overige apps, waaronder Bewegingslab Demo, zijn losse toepassingen.

Lagere uitleenvolgorde gaat voor. Quest 2 in-mdm heeft standaard 10, buiten-mdm 40, onzeker 60 en Quest 3S 100. De waarde blijft per toestel aanpasbaar. Alleen status `beschikbaar`, installatie `ja`, geen `planning-negeren` en geen actieve overlap leveren advies op. Gereserveerd en uitgeleend blokkeren; terug en geannuleerd niet. Aansluitende tijdvakken overlappen niet.

## Scenario's proberen

De begininstelling is **16 november 2026, 10:00 tot 12:00**. Gebruik die datum voor de proeven. Het vaste voorbeeld blijft later begrijpelijk.

| Proef | Verwacht resultaat |
| --- | --- |
| Open Interne VR-suite | Links DEMO-01, 03, 04, 05 en 21. Rechts DEMO-02, 22, 23, 06, 07 en 08. |
| Bekijk DEMO-02 | Rechts wegens reservering. Beide actieve overlappende boekingen tonen DUBBELE BOEKING. |
| Bekijk de overige rechterregels | Redenen: controleren, uitgeleend, updaten, planning-negeren en niet-uitleenbaar. |
| Kies Interne VR-suite - Kennismaking | Links alleen DEMO-01 en DEMO-03. De installatie van de suite bewijst niet dat deze module aanwezig is. |
| Kies Interne VR-suite - Besluitvorming | Links alleen DEMO-05 met laatste-headsetwaarschuwing; rechts DEMO-08. |
| Zet bij Besluitvorming eerst einde op 15:00, dan start op 14:00 | Links geen geschikte headset en geen waarschuwing. Rechts DEMO-05 door reservering en DEMO-08 door status. |
| Kies Ruimtereis Demo | Beide lijsten leeg: onbekende installatie telt niet als ja. |
| Kies Atelier Demo, herstel 10:00 tot 12:00 | Alleen DEMO-05 links, zonder waarschuwing omdat advies-meenemen nee is. |
| Kies Vormstudio Demo | MDM-toestellen met prioriteit 10 staan voor buiten-mdm met 40 en Quest 3S met 100. |

## Genereren

Benodigd: Python 3.10 of nieuwer en [requirements.txt](requirements.txt). [build-vr-demo.py](build-vr-demo.py) bevat alle fictieve configuratie en heeft geen template, privébestand of service nodig.

```sh
python3 -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
.venv/bin/python build-vr-demo.py
```

Op Windows gebruik je `.venv\Scripts\python.exe`. De routine-uitvoer heet `vr-uitleenplanner-demo.generated.xlsx`. Bestaande bestanden worden niet overschreven. Voor een andere datum of uitvoernaam:

```sh
.venv/bin/python build-vr-demo.py --demo-date 2026-11-16 --output nieuwe-demo.generated.xlsx
```

Python schrijft de formules; Excel berekent ze. Handmatig formules plakken is niet nodig. Staat de Excel-sessie op handmatige berekening, gebruik dan F9 of Formules > Nu berekenen. De v2-snapshot bevat opgeslagen Excel-resultaten.

## Herkomst en aanpassingen

Kevin stuurde het oorspronkelijke probleemoplossingsproces aan en werkte samen met Claude en Codex. AI schreef vrijwel alle code en voerde de Python-generator uit. Kevin verduidelijkte eisen, besprak oplossingen en controleerde het gedrag in Excel. De keuze voor de Python/Excel-werkwijze ontstond in die samenwerking.

Deze latere portfolioadaptatie is met Codex gemaakt. De tweede lijst volgt de latere bootstrap en het structuurontwerp, ook al ontbreekt die in de eerder gekozen opgeslagen template. De vier kernformules komen inhoudelijk overeen met de bootstrap. De rangschikking is geen nieuw algoritme.

Ten opzichte van v1 zijn de tweede lijst, representatieve gegevensomvang, het gedeelde softwarepakket via MDM, de gebruikelijke uitleenvolgorde, meegroeiende overzichtopmaak en formuleherstel op Documentatie hersteld. De laatste-headsetwaarschuwing gebruikt de bestaande bootstrapcorrectie: precies één beschikbaar toestel, niet nul. Alleen de oude opgeslagen template gebruikte nog nul of één.

## Onderhoud, controles en grenzen

Nieuwe headsets horen in Headsets én Installaties, met dezelfde unieke code. Apps horen op Software en als gelijknamige kolom in Installaties. Controlecellen signaleren ontbrekende codes en afwijkende appnamen. In Log kun je wijzigingen bijhouden; voeg alleen nieuwe regels toe. Documentatie bevat uitleg en herstelkopieën van de vier dynamische formules.

Voorbereide grenzen: Headsets tot rij 60, Software tot rij 80, Reserveringen tot rij 204, installatievalidatie tot AZ60 en overzichtopmaak tot BZ300. Breid tabel, formules, validatie en opmaak samen uit als je deze grenzen overschrijdt. Geplakte waarden worden niet altijd door Excel gecontroleerd. De dubbeleboekingswaarschuwing signaleert een conflict maar verhindert het niet.

De verificatie omvat 37 scenario's in native Excel voor beide lijsten, volgorde, uitsluitingsredenen, modules, waarschuwingen en tijdvakgrenzen, zonder formulefouten. Ook gecontroleerd: visuele weergaven, tabel- en validatiedefinities, een geïsoleerde build met alleen de dependencies en een scan op originele gegevens, externe koppelingen en metadata. De oorspronkelijke bestanden blijven ongewijzigd.

De previewengine rekent deze dynamische tabelverwijzingen niet betrouwbaar door; de rekencontrole gebruikt native Excel. Er is geen compatibiliteitsclaim voor andere spreadsheetprogramma's of Excel voor het web. `nu-in-gebruik` gebruikt de actuele klok; het advies gebruikt het gekozen tijdvak. Lege start en eind betekenen nu; alleen start betekent de volgende 24 uur.
