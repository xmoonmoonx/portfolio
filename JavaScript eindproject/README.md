# JavaScript Pokédex

Voor mijn JavaScript-eindopdracht maakte ik een Pokédex met gegevens uit PokéAPI. Je kunt Pokémon bekijken en een team van maximaal zes samenstellen. Het team blijft in je browser bewaard als je de pagina sluit.

De opdracht vroeg onder meer om evolutieketens, statistieken via canvas en een werkende mobiele layout. Ook ES-modules en caching hoorden bij de opdracht. Meertaligheid was de bonusopdracht. Ik vind vooral de compacte opzet geslaagd. In de [broncode](23-eindopdracht-javascript/) kun je de API-aanroepen, de huidige selectie en de schermweergave apart terugvinden.

Om de Pokédex lokaal te bekijken, open je `index.html` via een lokale webserver in de projectmap. Voor de gegevens en afbeeldingen is internet nodig.

## Wat gebeurt er als je snel doorklikt?

Ik werkte toen met AI in gewone chats en kopieerde de gegenereerde code zelf naar VS Code. Tijdens het bouwen testte ik de site handmatig.

Als ik van Bulbasaur naar Charmander wissel, wil ik dat alles wat ik in het detailvenster zie bij dezelfde Pokémon hoort. Zelfs voor een fractie van een seconde zou het vreemd zijn om de naam en afbeelding van Charmander te zien met daaronder de evolutieketen van Bulbasaur. Als de app die oude keten pas vervangt zodra de nieuwe binnen is, kan hij bij een trage verbinding lang blijven staan. Mislukt het verzoek, dan komt die vervanging misschien helemaal niet.

Daarom worden de naam, afbeelding en beschrijving samen bijgewerkt. De oude evolutieketen wordt bij het wisselen meteen gewist, zodat die plek leeg blijft terwijl de nieuwe keten laadt. De [selectielogica](23-eindopdracht-javascript/js/orchestrators/selectionOrchestrator.js) breekt eerdere verzoeken af en controleert het selectienummer. Komt er toch nog een antwoord voor Bulbasaur binnen, dan kan het de gegevens van Charmander niet overschrijven. Als alleen het ophalen van de nieuwe evolutieketen mislukt, wist de algemene foutafhandeling ook de al geladen details van Charmander.

Bij de bonusopdracht kwam een vergelijkbare vraag op: wat laat je zien als een beschrijving ontbreekt in de gekozen taal? Ik koos ervoor om dan de Engelse beschrijving te tonen als die beschikbaar is. De [taalselectie](23-eindopdracht-javascript/js/i18n/speciesText.js) regelt die volgorde. De namen in de evolutieketen blijven Engels. Om ook die te vertalen, zou de app voor elke Pokémon in de keten waarvan de soortgegevens nog niet zijn opgehaald, een extra API-aanroep moeten doen.

## Wat ik meenam naar het PHP-project

Naarmate de chats langer werden, begon AI opnieuw dingen voor te stellen die ik eerder al had afgewezen. Dan moest ik zelf terugzoeken waarom we een bepaalde keuze hadden gemaakt. Bij mijn [PHP-eindopdracht](../PHP%20eindproject/README-ai-generated-needs-kevin-review.md) ben ik daarom besluiten én afgewezen ideeën in de repository gaan vastleggen.
