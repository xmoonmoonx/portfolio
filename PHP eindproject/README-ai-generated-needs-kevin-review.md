---
status: draft
owner: Kevin
last-reviewed: 2026-11-25
source-confidence: unverified
---

# PHP blog en samenwerken met vastgelegde context

> AI-concept voor mijn portfolio, nog door mij persoonlijk na te lezen.

Voor mijn PHP-eindopdracht maakte ik een blog met auteursaccounts, berichten,
reacties, moderatie, zoeken en sorteren. Het project gebruikt PHP, MariaDB en Twig.
Voor mij was het ook een oefening in het structureren van een groter project en het
samenwerken met AI zonder alle eerdere keuzes in een chat te hoeven onthouden.

[Bekijk de code en oorspronkelijke installatie-instructies](25-eindopdracht-php/README.md).
De oorspronkelijke installatie-instructies missen twee stappen: het vaste URL-pad
aanpassen aan de eigen locatie en de TinyMCE-editorbestanden beschikbaar maken in de
publieke map. Lees vóór het opzetten het
[gedateerde supplement](supplement-2026-11-25-ai-generated-needs-kevin-review.md)
voor deze setupbeperkingen en de overige bevindingen.

## Opdracht en eigen keuzes

De [opdrachtsamenvatting](25-eindopdracht-php/docs/assignment-spec.md) is een bewerkte
werkreferentie, geen letterlijke kopie van de oorspronkelijke schoolopdracht. Die
originele tekst is niet meer beschikbaar. De samenvatting beschrijft onder meer
auteursrechten op eigen berichten, reacties, moderatie, zoeken, sorteren en een
teksteditor. Ook de bewuste weglating van e-mailmeldingen staat erin.

De documentatie benoemt vertaalbare interface-elementen in Nederlands, Engels en
Spaans als een eigen doel. Volgens mijn herinnering vroeg mijn docent daarnaast
mondeling om SQL en een klassendiagram. Zonder de originele opdracht wil ik niet
iedere technische keuze achteraf als verplichte of extra functionaliteit presenteren.

## Mijn bijdrage en die van AI

Ik plande het project in delen en besprak met AI de structuur, gewenste werking en
afwegingen. Claude leverde veel van de implementatiecode. Ik liet functies stapsgewijs
uitwerken en vroeg om momenten waarop ik het gedrag zelf kon proberen voordat we
verdergingen. Daarbij probeerde ik ook dingen die niet zouden moeten kunnen.
Dit was praktisch uitproberen, geen door mij opgesteld formeel testplan.

Na de voorbereiding werd de blog in één weekend gecodeerd. Dat weekend omvat niet
alle planning en latere aanpassingen. Mijn nadruk lag op het gewenste gedrag,
structuur en controle; dit project is geen claim dat ik PHP zelfstandig diepgaand
beheerste. De concrete onderdelen die ik in een gesprek wil toelichten, moet ik
zelf kunnen lezen en uitleggen.

## Context buiten de chat bewaren

Bij mijn [JavaScript-project](../JavaScript%20eindproject/README-ai-generated-needs-kevin-review.md)
merkte ik dat lange gesprekken eerdere keuzes niet betrouwbaar vasthielden. Voor
PHP legde ik daarom zowel besluiten als afgewezen alternatieven vast. Zo kon ik
iets beslissen, het uit mijn hoofd laten en het later terugvinden.

[DEV_SOP.md](25-eindopdracht-php/DEV_SOP.md) beschrijft mijn ideeën over samenwerken,
aannames zichtbaar maken en omgaan met onduidelijkheid. De
[besluiten](25-eindopdracht-php/docs/decisions.md) en
[afgewezen voorstellen](25-eindopdracht-php/docs/rejected-decisions.md) geven die
samenwerking inhoudelijke grenzen. AI moest niet telkens hetzelfde gesprek opnieuw
beginnen of ongemerkt een ander ontwerp kiezen.

Er kwam ook kleine automatisering bij: de
[pre-commit-hook](25-eindopdracht-php/tools/githooks/pre-commit) genereert een overzicht
van de projectstructuur en verzamelt broncodeheaders. Dat ondersteunt het bijhouden
van context, maar controleert niet automatisch of alle uitleg inhoudelijk nog klopt.

## Twee concrete afwegingen

**Moderatie volgen zoals de opdracht was geïnterpreteerd.** Het ontwerp bevatte
verschillende rollen. De vastgelegde discussie wees strengere moderatierechten af:
de opgeslagen opdrachtsamenvatting gaf alle ingelogde auteurs de mogelijkheid om
reacties te modereren. De keuze en de reden werden bewaard, zodat dit voorstel niet
steeds opnieuw als vanzelfsprekende verbetering terugkwam.

**Een refactor uitstellen.** Het ontwerp voorzag aparte services voor berichten,
reacties en rechten. Een deel van de coördinatie bleef uiteindelijk in
`public/index.php`. De documentatie legt vast dat verplaatsen naar aparte services
vlak voor inleveren integratierisico zou toevoegen. De
[weergave van de huidige services](25-eindopdracht-php/docs/diagrams/services-current.md)
maakt daarom onderscheid tussen bestaande code en geplande uitbreidingen.

## Terugblik op de hoeveelheid documentatie

De documentatie hielp mij een groter project te overzien dan ik in dezelfde tijd
zonder die vastgelegde context had kunnen maken. Tegelijk vraag ik me achteraf af
of ik er te ver in ben gegaan. Er zijn meerdere beschrijvingen en diagrammen van
de structuur, terwijl plannen en uitvoering niet overal gelijklopen. Dat maakt
het ook lastiger om te bepalen welk document je voor een bepaalde vraag nodig hebt.

Een volgende keer zou ik dezelfde waarde met minder overlap proberen te bereiken:
een beknopte ingang, duidelijke besluiten met redenen en een herkenbaar onderscheid
tussen wat gebouwd is en wat nog een plan is. Deze portfolio bewaart de oorspronkelijke
opzet zodat zowel het nut als die onderhoudslast zichtbaar blijft.

## Grenzen van het resultaat

De [bekende beperkingen](25-eindopdracht-php/docs/known-limitations.md) noemen onder
meer het verschil tussen toegestane editoropmaak en HTML-filtering, de uitgestelde
service-refactor en niet-geïmplementeerde purge-functionaliteit. Ook reactie-threads
staan in het ontwerp, maar zijn volgens de implementatienotities nog geen werkende
functie. Een databasekolom of diagram is dus niet hetzelfde als een afgeronde feature.

Deze toelichting is opgesteld op basis van de bestanden en mijn terugblik. Op
25 november 2026 heeft de AI-assistent daarnaast een beperkte browser- en setupcontrole
uitgevoerd. Het [gedateerde supplement](supplement-2026-11-25-ai-generated-needs-kevin-review.md)
beschrijft de resultaten, ontbrekende installatie-instructies en onderhoudspunten.
De oorspronkelijke projectdocumentatie en code zijn daarbij niet aangepast.
