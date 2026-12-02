---
status: draft
owner: Kevin
last-reviewed: 2026-12-02
source-confidence: unverified
---

# JavaScript Pokédex

> AI-concept voor mijn portfolio, nog door mij persoonlijk na te lezen.

Voor mijn JavaScript-eindopdracht maakte ik een Pokédex met gegevens uit PokéAPI.
Je kunt Pokémon bekijken, informatie in verschillende talen lezen en een team van
maximaal zes Pokémon samenstellen dat lokaal in de browser wordt bewaard.

Op 1 december 2026 vond ik mijn tekstkopie van de oorspronkelijke opdracht terug,
met eigen notities en verwijzingen naar de voorbeeldafbeeldingen. De opdracht vroeg
om een Pokédex met onder meer teambeheer, lokale opslag, statistieken via canvas,
generaties en evolutieketens. Ook ES modules, caching, een werkende mobiele layout
en grondig testen waren voorgeschreven. Meertaligheid was de bonusopdracht.

De precieze module-indeling, het omgaan met snel wisselende selecties en de
terugval bij ontbrekende vertalingen waren keuzes in de uitwerking. De voorbeelden
hieronder lichten die uitwerking toe.

[Bekijk de broncode](23-eindopdracht-javascript/).

## Mijn bijdrage en samenwerking met AI

Ik werkte met AI in gewone chats en kopieerde de gegenereerde code handmatig naar
VS Code. Ik bepaalde hoe de site zich moest gedragen en probeerde hem uit, ook door
snel te wisselen en situaties op te zoeken waarin iets mis kon gaan. De aandacht voor
zulke situaties kwam uit mijn eigen planning en uitproberen. De precieze verdeling
per wijziging is niet meer terug te halen uit de bestanden: veel overleg stond alleen
in de chats.

Ik vind vooral de compacte opzet geslaagd. API-aanroepen, applicatiestatus en
schermweergave zijn verdeeld over afzonderlijke modules. De opmerkingen bovenaan
veel bestanden beschrijven hun verantwoordelijkheid en waar je bij problemen kunt
beginnen zoeken.

## Twee voorbeelden uit de code

### Snel wisselen tussen Pokémon

Als je een andere Pokémon kiest terwijl een vorig verzoek nog loopt, mag een laat
antwoord niet alsnog de oude selectie tonen. De
[selectielogica](23-eindopdracht-javascript/js/orchestrators/selectionOrchestrator.js)
breekt eerdere verzoeken af en controleert daarnaast met een selectienummer of een
antwoord nog bij de huidige keuze hoort.

De Pokémon- en soortgegevens worden samen opgehaald en als één geheel doorgegeven
aan de weergave. De evolutieketen wordt apart geladen en bij een nieuwe selectie
eerst gewist. Zo is in de code expliciet geregeld welke gegevens bij elkaar horen.

### Ontbrekende vertalingen

Niet iedere beschrijving is in elke taal aanwezig. De
[taalselectie voor soortteksten](23-eindopdracht-javascript/js/i18n/speciesText.js)
zoekt eerst de gewenste taal en valt daarna terug op Engels. Voor Japans is een
aparte voorkeursvolgorde vastgelegd. Als ook de terugval ontbreekt, geeft de functie
geen tekst terug. De keuze van een beschrijving staat daarmee los van het tekenen
van het scherm.

## Wat ik meenam naar het PHP project

De lange chats begonnen te schuren: eerder gemaakte keuzes raakten uit beeld en
ideeën die ik al had afgewezen kwamen opnieuw terug. Ik wilde context daarom dichter
bij het project bewaren. Bij de latere
[PHP-opdracht](../PHP%20eindproject/25-eindopdracht-php/) ging ik eisen, besluiten,
afgewezen alternatieven en samenwerkingsafspraken veel uitgebreider vastleggen.

Dit JavaScript-project laat het begin van die behoefte zien. Het is geen voorbeeld
waarbij alle ontwerpbesluiten al netjes in de repository waren gedocumenteerd.

## Uitproberen en grenzen

De applicatie bestaat uit statische HTML, CSS en JavaScript-modules. Serveer de map
`23-eindopdracht-javascript` via een lokale webserver en open `index.html` via die
server. Voor de API-gegevens en afbeeldingen is internet nodig. De ontwikkeldependency
Prettier is bedoeld voor codeopmaak; er is geen buildstap voor de browsercode.

Mijn controles tijdens het project waren handmatig. Het huidige `npm test`-script is
een placeholder, geen testsuite. De selectiemodule noemt bovendien een bekende grens:
een netwerkverzoek dat blijft hangen heeft nog geen expliciete timeout. Deze
portfoliotoelichting is gebaseerd op de broncode en mijn terugblik. Op 25 november 2026
voerde de AI-assistent een aanvullende browsercontrole uit. Selectie, een korte reeks
snelle wisselingen, taalkeuze en het toevoegen, hernoemen, bewaren en verwijderen van
teamleden werkten in die controle, ook met een smalle browserweergave.

Die recente controle is geen bewijs van mijn oorspronkelijke tests. Er bleven
verbeterpunten zichtbaar: een lege beginstaat zonder instructie, beperkte
toetsenbordbediening en gedeeltelijke vertaling. Evolutienamen komen uit de API-keten;
vertalingen daarvan vragen aanvullende soortgegevens die de huidige implementatie
niet ophaalt. Fysieke mobiele apparaten zijn niet opnieuw getest.

Een aanvullende modulecontrole door de AI-assistent op 25 november 2026 bevestigde
een foutpad: als alleen het ophalen van de evolutieketen mislukt, worden ook de al
geladen Pokémon-details gewist en verschijnt de algemene foutmelding. De controle
gebruikte een tijdelijke kopie van de oorspronkelijke modules met gesimuleerde
API-antwoorden, waaronder een HTTP 503 voor de evolutieketen. Dit was geen nieuwe
browsertest. De fout is hier vastgelegd; de projectcode is niet aangepast.
