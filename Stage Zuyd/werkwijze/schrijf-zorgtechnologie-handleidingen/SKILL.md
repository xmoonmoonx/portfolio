---
name: schrijf-zorgtechnologie-handleidingen
description: Schrijf, herstructureer en onderhoud beknopte Nederlandse gebruikershandleidingen voor zorgtechnologische apparaten en applicaties in een onderwijs- of uitleenomgeving. Gebruik deze skill bij een nieuwe handleiding, een lokale apparaattest, het verwerken van fabrikantdocumentatie of notities, het toevoegen van screenshots, het scheiden van operator- en gebruikersinstructies, of het beoordelen en inkorten van een bestaande handleiding.
---

# Zorgtechnologiehandleidingen schrijven

Portfolioadaptatie van Kevins stageskill, gemaakt op 2026-10-14. De oorspronkelijke
werkwijze en schrijfvoorkeuren blijven herkenbaar; interne afhankelijkheden zijn
vervangen door afspraken voor de actuele opdracht. Zie de
[portfolio-uitleg](../../README-ai-generated-needs-kevin-review.md#hoe-de-schrijfinstructies-ontstonden) voor herkomst en afbakening.
Deze skill voert alleen werkzaamheden uit wanneer de gebruiker daarom vraagt.

## Start

1. Lees de opdracht en een eventueel meegeleverd handleidingenoverzicht. Werk aan de
   gevraagde handleiding; kies niet zelfstandig een volgende kandidaat.
2. Lees `references/schrijfstijl.md` voor Kevins huidige schrijf- en werkvoorkeuren.
3. Lees `references/inclusieve-clienttaal.md` wanneer mensen, beperkingen,
   ondersteuningsbehoeften of zorgsituaties worden beschreven.
4. Volg de geldende instructies van de werkrepository. De portfolio bevat geen kopie
   van de interne stage-instructies die deze skill oorspronkelijk gebruikte.
5. Zoek naar bestaande projectbestanden, fabrikantdocumentatie, foto's, notities en
   sessielogs voordat je een structuur kiest.
6. Werk eerst samen in de Markdown-bron. Exporteer pas wanneer de inhoud bijna stabiel is.
7. Vraag bij een nieuwe handleiding of ook een kleine QR-infokaart nodig is. Lees bij een
   bevestiging `references/qr-infokaarten.md`.
8. Lees `references/tooling.md` wanneer je PDF- of Office-bronnen verwerkt, afbeeldingen
   voorbereidt of een Word-proefversie controleert.

Gebruik het overzicht als planningstracker, niet als bewijs dat er nergens anders al een
concept bestaat.

## Doel van de handleidingen

De oorspronkelijke onderwijscontext was het inspireren van toekomstige
zorgprofessionals met technologie. Een handleiding hoeft daarom niet alleen efficiënt
naar correct gebruik te leiden. Geef genoeg houvast om zelfstandig te beginnen en maak daarna ruimte voor
verkenning, nieuwsgierigheid en professionele reflectie.

Laat vooral functies zien die duidelijk maken wat het apparaat toevoegt aan een gewone
oplossing. Nodig de lezer gericht uit iets uit te proberen, te vergelijken of vanuit een
zorgsituatie te bekijken. Maak daarvan geen volledige featurecatalogus of uitgewerkt
lesprogramma.

Behandel startervoorbeelden niet als decoratieve extra's. Een handleiding die eindigt
wanneer het apparaat technisch werkt, kan de lezer achterlaten met de vraag waarom de
technologie interessant is. Voeg waar passend enkele laagdrempelige activiteiten toe die
direct uitvoerbaar zijn, uitnodigen tot samen uitproberen en de relevante mogelijkheden
van het apparaat voelbaar maken.

## Werkvolgorde

### 1. Baken de handleiding af

- Bevestig het exacte product en model.
- Bepaal wie de handelingen uitvoert: gebruiker, docent/begeleider of beheerder.
- Bepaal het gewenste eindpunt, bijvoorbeeld zelfstandig opstarten en afsluiten.
- Bepaal de gebruikssituatie, bijvoorbeeld zelfstandig gebruik, een korte workshopstation
  of technische opzet door een operator.
- Maak naast een volledige `-handleiding.md` alleen een lean `-workshop.md` wanneer de
  gebruikssituatie of gebruikersbegeleiding een eigen, coherente taak vormt.
- Bevestig medium-impact structuurkeuzes met Kevin voordat je een volledige draft maakt.

### 2. Bouw een feitenbasis

- Geef een lokaal doorlopen werkwijze voorrang bij het beschrijven van de lokale opstelling.
- Volg voor bronkeuze, schijnbare bronconflicten en kwantitatieve claims de sectie
  `Bewijs en onzekerheid` in `references/schrijfstijl.md`.
- Noteer verschillen tussen de lokale situatie en de fabrieksinstelling.
- Zoek bij een vergrendeld apparaat eerst naar taakgerichte schermvoorbeelden in actuele
  fabrikantdocumentatie.
- Gebruik een fabrikantscreenshot als voorbeeld wanneer de bediening overeenkomt en
  alleen voorbeeldinhoud, zoals activiteiten of sjablonen, afwijkt. Benoem relevante
  lokale verschillen in de tekst.
- Markeer onbevestigde details met `[UNCERTAIN: verify locally]`,
  `[TODO: check with reviewer]` of `[ASSUMPTION: ...]`. Presenteer geen waarschijnlijke
  gok als feit.

### 3. Maak de minimale bruikbare structuur

Gebruik alleen secties die de taak nodig heeft. Een eenvoudige apparaathandleiding begint
meestal met:

```markdown
---
status: draft
owner: Kevin
last-reviewed: YYYY-MM-DD
source-confidence: unverified
---

# Productnaam

Korte uitleg van doel en gebruik.

## Knoppen of onderdelen

## Opstarten

## Gebruik

## Uitzetten en opbergen

## Bij een veelvoorkomend probleem
```

Laat lege of niet-relevante secties weg. Gebruik voor een complexe operatoropstelling een
korte hoofdroute bovenaan en gedetailleerde naslag eronder. Leg deze structuur niet op aan
een eenvoudig apparaat.

Stel bij het kiezen van de structuur een kort afbeeldingsplan op: welke handelingen
verdienen een foto of screenshot, welke bron levert die, en welke verborgen of
niet-vanzelfsprekende fysieke elementen een foto nodig hebben. Leg het plan vast in
`project-notities.md` of een `afbeeldingen/README.md`, ook wanneer de beelden later door
een persoon worden gemaakt.

Streef voor een eenvoudige gebruikershandleiding naar één pagina. Een dubbelzijdig blad
van twee pagina's is de gebruikelijke bovengrens, met de startroute op de voorzijde en
verkenning op de achterzijde. Zie `references/schrijfstijl.md` voor de indeling en de
overgangscue. Ga alleen over twee pagina's heen wanneer de taakcomplexiteit, veiligheid
of benodigde zelfstandigheid dat echt vereist.

### 4. Schrijf voor handelen

- Zet de normale hoofdroute vóór uitzonderingen en achtergrond.
- Begin elke stap met een concrete handeling.
- Gebruik exacte labels van knoppen en menu's.
- Geef genoeg instructie om de eerste drempel weg te nemen, maar laat ruimte om functies
  zelfstandig te ontdekken.
- Gebruik korte verkenningssuggesties voor functies die zorgprofessionals kunnen
  inspireren of een relevante toepassing zichtbaar maken.
- Kies starteractiviteiten die snel resultaat geven, weinig uitleg nodig hebben en
  individueel of samen plezierig zijn om uit te proberen.
- Maak belangrijke bedieningsinformatie zichtbaar onder een duidelijke kop zoals
  `## Knoppen`; verstop kernhandelingen niet in een algemene tabel.
- Zet waarschuwingen direct vóór de risicovolle stap.
- Volg voor het wel of niet opnemen van waarschuwingen het waarschuwingsbeleid in
  `references/schrijfstijl.md`.
- Gebruik tabellen alleen voor echte vergelijking of naslag.
- Schrap tekst die de actie, keuze, veiligheid of foutafhandeling niet verandert.
- Documenteer de gekozen lokale route, niet alle mogelijkheden van het product.
- Pas de inhoudsfilters uit `references/schrijfstijl.md` toe. Laat niet-taakgerichte
  achtergrond, ecosystemen, volledige optielijsten, opgeloste eigenaardigheden en
  interne onderzoeksredenen uit de gebruikersversie.

### 5. Verifieer lokaal

Maak bij iedere nieuwe handleiding vooraf een lokale testlijst in `project-notities.md`.
Leg testbevindingen en hun afhandeling daar vast, zodat een volgende sessie ziet wat al is
gecontroleerd en wat nog openstaat.

Zet bovenaan `project-notities.md` een provenance-notitie wanneer het concept zonder
inhoudelijke controle per apparaat door Kevin is gemaakt, bijvoorbeeld in een batchrun:

> AI-gegenereerd concept zonder inhoudelijke controle per apparaat door Kevin. Behandel
> iedere claim als onbevestigd totdat de lokale testronde is doorlopen.

Loop de hoofdroute op het lokale apparaat door wanneer dat mogelijk is. Controleer:

- volgorde en resultaat van elke stap;
- exacte knop-, menu- en lampnamen;
- eerste gebruik, normaal afsluiten, opladen en opslag;
- veelvoorkomende blokkades en herstelstappen;
- verschillen door account, rol, configuratie of accessoire.

Laat waar mogelijk iemand die het apparaat nog niet kent de handleiding uitvoeren. Een
gegenereerd document is pas opgeleverd nadat de hoofdroute in de echte gebruikssituatie is
gecontroleerd.

Werk `last-reviewed` en `source-confidence` alleen bij voor het niveau dat daadwerkelijk is
behaald.

### 6. Werk tracker en output bij

- Werk een meegeleverd planningsoverzicht bij wanneer dat bij de opdracht hoort en
  de status aantoonbaar verandert. Zonder overzicht is de documentstatus voldoende.
- Bewaar bron-Markdown als leidend document.
- Exporteer met Pandoc naar een `.generated.docx` wanneer een Word-versie nodig is.
- Maak voor een oplevering een apart, getrackt versiebestand zoals `handleiding-v1.docx`
  of `handleiding-v1.pdf`. `.generated.`-bestanden blijven tijdelijke werkexports en
  worden niet getrackt. Werk bij zo'n oplevering in één keer bij: `last-reviewed`,
  `source-confidence` op het daadwerkelijk behaalde niveau, de tracker, en de controle of
  een eventuele QR-infokaart nog inhoudelijk klopt.
- Behandel een verzoek om een Word-bestand te maken om zelf de lengte te bekijken als
  alleen een exportverzoek: genereer het bestand en geef het aan Kevin zonder
  paginatelling, analyse of rendercontrole.
- Geef alleen een paginatelling of lengteschatting wanneer daar expliciet om wordt
  gevraagd.
- Render en controleer alle pagina's pas wanneer een verzorgde, geverifieerde of
  overdrachtsklare Word-versie wordt gevraagd.
- Pas afbeeldingsbreedtes gericht in Markdown aan wanneer de proefversie daardoor
  duidelijk bruikbaarder wordt.
- Schrijf de tekst voor een QR-infokaart als apart introductiemiddel wanneer dit bij de
  opdracht hoort. Spreek af wie de visuele opmaak verzorgt en welk sjabloon beschikbaar
  is. Behandel de kaart niet als vervanging van de handleiding.
- Spreek af wie de inhoudelijke reviewer is. In de stage was dat de supervisor.
  Gebruik `verified` pas na die review; `verified-locally` beschrijft uitsluitend
  de daadwerkelijk uitgevoerde lokale controle.

## Kwaliteitscontrole

- Kan de beoogde lezer de hoofdtaak uitvoeren zonder mondelinge aanvulling?
- Maakt het document duidelijk wat dit apparaat interessant kan maken voor toekomstige
  zorgprofessionals?
- Is er ruimte voor gerichte verkenning zonder dat het document een featurecatalogus of
  volledig stappenplan wordt?
- Beschrijft cliëntcontext mensen gelijkwaardig en zonder diagnose-aannames, medelijden,
  heldenverhalen of normaliserende taal?
- Staat de snelste normale route vroeg in het document?
- Is elk apparaatspecifiek feit herleidbaar of als onzeker gemarkeerd?
- Zijn operatorstappen gescheiden van eindgebruikersstappen waar nodig?
- Staan waarschuwingen en herstelstappen op het moment dat ze relevant worden?
- Zijn screenshots taakgericht, leesbaar en vrij van onnodige persoonsgegevens?
- Zijn productlabels, standaarden, wandmontage en andere niet-taakgerichte beelden
  weggelaten?
- Is bij de start bevestigd of een QR-infokaart nodig is?
- Komt een eventuele QR-infokaart inhoudelijk overeen met de geverifieerde handleiding?
- Zijn redenen, brononderzoek en interne caveats uit de gebruikersversie gehouden?
- Beschrijft het document alleen routes en details die in deze lokale gebruikssituatie
  relevant zijn?
- Is alle tekst die alleen decoratie of trivia is geschrapt?

## Status en herkomst

Gebruik het statusblok uit stap 3 ook in projectnotities.

Pas eigenaar en datum aan de opdracht aan. Mogelijke statussen zijn `draft`, `working`,
`verified` en `deprecated`; bronvertrouwen is `unverified`, `verified-locally` of
`verified-by-stakeholder`. De status is geen garantie voor alle productclaims. Leg
precies vast wat is gecontroleerd, door wie en wat nog openstaat. Noteer bij een
AI-concept, indien bekend, tool, modelnaam en generatiedatum. Leid de modelnaam niet
af uit de datum of schrijfstijl.

## Onderhoud van deze skill

- Nieuwe of aangescherpte inhouds-, stijl- en waarschuwingsregels landen alleen in
  `references/schrijfstijl.md`. Voeg ze niet ook hier toe.
- Dit bestand beschrijft alleen de werkvolgorde en verwijst voor beleid naar de
  references. Controleer bij een nieuwe les eerst of een bestaande regel kan worden
  aangescherpt voordat je een regel toevoegt.
