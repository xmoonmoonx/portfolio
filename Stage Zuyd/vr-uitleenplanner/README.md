# VR-uitleenplanner uitproberen

Open de [Excel-demo](vr-uitleenplanner-demo-v2.xlsx) in Excel. Op het eerste tabblad **Uitleenadvies** kies je in de velden linksboven de software en het tijdvak. Links zie je welke headsets je kunt uitlenen. Rechts staan de overige headsets met de gekozen software en de reden waarom ze afvallen.

## Scenario's proberen

Gebruik **16 november 2026** en kies **Interne VR-suite - Besluitvorming**.

| Tijdvak | Wat je ziet |
| --- | --- |
| 10:00 tot 12:00 | DEMO-05 is als enige beschikbaar. DEMO-08 staat rechts vanwege de toestelstatus. |
| 14:00 tot 15:00 | Zet eerst de eindtijd op 15:00 en dan de begintijd op 14:00. DEMO-05 staat nu ook rechts, vanwege een reservering. De lijst links is leeg. |

## Onderhoud en grenzen

Collega’s kunnen later zelf een headset toevoegen door op de tabbladen **Headsets** en **Installaties** dezelfde headsetcode te gebruiken. Het advies toont alleen toestellen waarop de gekozen software als geïnstalleerd staat. Bij een dubbele boeking verschijnt een waarschuwing. De reservering wordt wel opgeslagen.

## Zelf een demobestand genereren

De portfolio-demo is na mijn stage met Codex gemaakt en bevat fictieve gegevens. Mijn keuzes tijdens de stage staan in de [projecttoelichting](projecttoelichting.md).

Om zelf een werkboek te genereren, voer je met Python 3.10 of hoger in deze map de volgende opdrachten uit:

```sh
python3 -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
.venv/bin/python build-vr-demo.py
```

Op Windows gebruik je `.venv\Scripts\python.exe` voor de laatste twee opdrachten. Het nieuwe bestand heet `vr-uitleenplanner-demo.generated.xlsx`.
