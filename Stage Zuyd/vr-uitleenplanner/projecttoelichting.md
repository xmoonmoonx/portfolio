# VR-uitleenplanner: bruikbaar blijven na mijn stage

Tijdens mijn stage bij de Technology Space van Zuyd Hogeschool werd mij gevraagd de administratie van VR-headsets bruikbaarder te maken. De bestaande Excel-lijsten legden vast welke software op welke headset stond, maar hielpen niet om te bepalen welke headset op een bepaald moment beschikbaar was. Daarom moesten ook reserveringen op een overzichtelijke manier vastgelegd worden.

**Probeer de [Excel-demo met fictieve gegevens](vr-uitleenplanner-demo-v2.xlsx).** De [gebruiksuitleg](README.md#scenarios-proberen) bevat concrete scenario's en verwachte uitkomsten.

## Ontwerpen voor de mensen die ermee verder moesten

Het eindproduct was een Excel-bestand voor gebruik via Teams. Collega's moesten toestellen, installaties en reserveringen kunnen bijhouden nadat mijn stage voorbij was. Hosting en doorlopend technisch beheer maakten een aparte webapp minder geschikt. Python diende om het bestand te maken; het was geen programma dat collega's voor iedere reservering moesten uitvoeren.

Ik wilde ook dat andere collega's nieuwe headsets konden toevoegen zonder de planner opnieuw te laten bouwen. Een zichtbare uitleenvolgorde maakte duidelijk welke headsets bij voorkeur werden uitgeleend en liet collega's die volgorde aanpassen. Het advies combineerde die volgorde met geïnstalleerde software, toestelstatus en overlappende reserveringen.

## Mijn bijdrage en die van AI

Ik was de enige persoon die aan deze planner werkte. Claude en Codex schreven vrijwel alle code; ik liet AI ook de Python-generator uitvoeren. Mijn bijdrage zat vooral in het verduidelijken van eisen, bespreken van oplossingen, begrenzen van de omvang en controleren van het gedrag in Excel.

Tijdens het bouwen probeerde ik tussenversies uit en zocht ik situaties waarin ze niet deden wat ik verwachtte. Na het opleveren kreeg ik ook feedback van Elze, mijn stagebegeleider, toen zij de planner ging gebruiken.

### Waarom ontbreekt deze headset?

Op eigen initiatief heb ik een toestelstatus laten opnemen in de planner. Ik verwachtte dat het bij een groeiend aantal headsets handig zou zijn om per toestel te kunnen aangeven of het uitgeleend mocht worden.

Na oplevering vroeg Elze waarom een bepaalde headset niet in het uitleenadvies verscheen. Ze wist dat de gevraagde software erop stond en dacht dat er iets misging in Excel. De headset stond in de planner op ‘niet-uitleenbaar’. Dat verklaarde de uitkomst, maar op het eerste tabblad kon Elze die reden niet zien.

De versie die ik aan Elze had opgeleverd liet alleen het uitleenadvies zien. Na die feedback heb ik daar een tweede lijst naast laten zetten en aan Elze gegeven. Beide lijsten zijn in de demo te zien. Links zie je welke headsets je kunt uitlenen. Rechts zie je welke andere headsets de gekozen software ook hebben en waarom ze afvallen, bijvoorbeeld door hun status of een reservering.

Voor deze portfolio-demo heb ik fictieve gegevens gebruikt. De [gebruiksuitleg](README.md#onderhoud-en-grenzen) beschrijft hoe je headsets toevoegt en hoe de planner omgaat met dubbele boekingen.
