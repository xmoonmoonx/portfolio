---
status: draft
owner: Kevin
last-reviewed: 2026-12-02
source-confidence: unverified
---

# VR-uitleenplanner: bruikbaar blijven na mijn stage

> Concepttekst op basis van mijn terugblik en de teruggehaalde projectgesprekken. Nog door mij na te lezen en in mijn eigen woorden af te ronden.

Tijdens mijn stage bij de Technology Space van Zuyd Hogeschool werd mij gevraagd de administratie van VR-headsets bruikbaarder te maken. De bestaande Excel-lijsten legden vast welke software op welke headset stond, maar hielpen niet om te bepalen welke headset op een bepaald moment beschikbaar was. Daarom moesten ook reserveringen op een overzichtelijke manier vastgelegd worden.

**Probeer de [Excel-demo met fictieve gegevens](vr-uitleenplanner-demo-v2.xlsx).** De [gebruiksuitleg](README-ai-draft.md#scenarios-proberen) bevat concrete scenario's en verwachte uitkomsten.

## Ontwerpen voor de mensen die ermee verder moesten

Het eindproduct was een Excel-bestand voor gebruik via Teams. Collega's moesten toestellen, installaties en reserveringen kunnen bijhouden nadat mijn stage voorbij was. Hosting en doorlopend technisch beheer maakten een aparte webapp minder geschikt. Python diende om het bestand te maken; het was geen programma dat collega's voor iedere reservering moesten uitvoeren.

Ik wilde ook dat andere collega's nieuwe headsets konden toevoegen zonder de planner opnieuw te laten bouwen. Een zichtbare uitleenvolgorde maakte duidelijk welke headsets bij voorkeur werden uitgeleend en liet collega's die volgorde aanpassen. Het advies combineerde die volgorde met geïnstalleerde software, toestelstatus en overlappende reserveringen.

## Mijn bijdrage en die van AI

Ik was de enige persoon die aan deze planner werkte. Claude en Codex schreven vrijwel alle code; ik liet AI ook de Python-generator uitvoeren. Mijn bijdrage zat vooral in het verduidelijken van eisen, bespreken van oplossingen, begrenzen van de omvang en controleren van het gedrag in Excel.

Tijdens het bouwen probeerde ik tussenversies uit en zocht ik situaties waarin ze niet deden wat ik verwachtte. Na het opleveren kreeg ik ook feedback van Elze, mijn stagebegeleider, toen zij de planner ging gebruiken.

### Een headset toevoegen bracht een ontwerpfout aan het licht

Bij een test op 1 juni voegde ik een headset toe en kreeg ik een `#N/A`-fout. AI stelde daarna vast dat een formule aannam dat de tabellen met toestellen en installaties dezelfde rijvolgorde hadden. De oplossing werd een koppeling op headset-code, met een controle op ontbrekende koppelingen.

Dit was een concrete toets van mijn eis dat de planner moest kunnen meegroeien. Nieuwe headsets moeten nog steeds in beide brontabellen worden ingevoerd; de uitbreiding gebeurt niet volledig automatisch.

### Ook uitleggen waarom een headset ontbreekt

Een headset kan de juiste software hebben en toch niet uitleenbaar zijn. Op 15 juni vroeg ik om ook die toestellen zichtbaar te maken. Na het bespreken van alternatieven koos ik voor twee lijsten naast elkaar: het uitleenadvies en de overige toestellen met de gekozen software, inclusief de reden waarom ze niet beschikbaar waren.

Die uitbreiding maakte onderscheid tussen een ontbrekende installatie, een blokkade door de toestelstatus en een reservering. De meegeleverde portfolio-demo bevat beide lijsten. De begininstelling toont zowel beschikbare toestellen als toestellen die door een reservering of hun status niet uitleenbaar zijn. Onzekere installaties verschijnen in geen van beide lijsten.

## Wat dit voorbeeld laat zien

Voor mij zat de belangrijkste controle in het uitvoeren van echte beheerhandelingen: blijft het advies kloppen als de inventaris of een reservering verandert? Een bestand dat zonder foutmelding opent, beantwoordt die vraag nog niet.

De demo is een latere portfolioadaptatie met fictieve gegevens. De [technische toelichting](README-ai-draft.md#herkomst-en-aanpassingen) beschrijft de wijzigingen en beperkingen. Zo waarschuwt de planner voor dubbele boekingen, maar verhindert hij ze niet. De oorspronkelijke operationele administratie is niet opgenomen.
