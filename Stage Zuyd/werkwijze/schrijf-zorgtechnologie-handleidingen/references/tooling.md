---
status: working
owner: Kevin
last-reviewed: 2026-10-14
source-confidence: unverified
---

# Beschikbare document- en beeldtools

Deze referentie beschrijft de hulpmiddelen en concrete exportproblemen uit de
stageomgeving. Controleer welke tools en fonts in de huidige omgeving beschikbaar
zijn; hun aanwezigheid wordt niet door deze portfolio geleverd. De aanpassing van
2026-10-14 is niet opnieuw als exportworkflow getest. De Markdownbron blijft leidend;
de definitieve visuele opmaak volgt de opdracht.

## PDF

Gebruik Poppler wanneer beschikbaar:

- `pdfinfo` voor metadata en paginatelling;
- `pdftotext` voor doorzoekbare tekst;
- `pdfimages` voor het uitpakken van oorspronkelijke afbeeldingen;
- `pdftoppm` voor het renderen van PDF-pagina's naar rasterafbeeldingen.

Zoek eerst met `pdftotext`. Render of extraheer alleen de pagina's en afbeeldingen die
nodig zijn.

## Afbeeldingen

Gebruik ImageMagick via `magick` en `identify` wanneer beschikbaar:

- controleer afmetingen en bestandsinformatie;
- snijd relevante schermdelen uit fabrikantdocumentatie;
- maak tijdelijke contactbladen voor visuele controle;
- converteer alleen wanneer het doelformaat dat vereist.

ExifTool kan worden gebruikt voor metadata-inspectie wanneer beschikbaar. Gebruik metadata als hulpmiddel, niet als
bewijs dat een afbeelding inhoudelijk actueel is.

## Office-bestanden

LibreOffice kan via `soffice` worden gebruikt voor headless conversie en rendering. Gebruik voor
geautomatiseerde Word-controle bij voorkeur de document-renderworkflow van de actieve
AI-omgeving. Die gebruikt een tijdelijk profiel en voorkomt conflicten met een geopende
LibreOffice-sessie.

Start `soffice` vanuit Codex op macOS niet rechtstreeks. Een geïsoleerd
`UserInstallation`-profiel alleen is niet voldoende: LibreOffice kan crashen wanneer het
de app-specifieke `TMPDIR` van Codex overneemt. Gebruik de document-renderworkflow. Die
zet `TMPDIR`, `TEMP` en `TMP` op `/private/tmp` en maakt daarnaast een geïsoleerd,
schrijfbaar `HOME`, XDG-cache en LibreOffice-profiel.

Voor een gewone Word-proefexport is LibreOffice niet nodig. Gebruik dan alleen Pandoc.
Start de renderworkflow pas wanneer Kevin expliciet om visuele controle, paginatelling of
een verzorgde export vraagt.

## Word-proefversie

Gebruik Pandoc wanneer beschikbaar. Genereer vanuit de map van de Markdownbron, zodat relatieve
afbeeldingspaden correct worden gevonden:

```sh
pandoc handleiding.md -o handleiding.generated.docx
```

Render het Word-bestand alleen naar pagina-afbeeldingen wanneer een verzorgde,
geverifieerde of overdrachtsklare versie is gevraagd, en controleer dan iedere pagina. Bij
een gewoon exportverzoek is de Pandoc-export het eindpunt. Noteer een paginatelling alleen
op verzoek en als indicatie, niet als definitieve lengte: de menselijke eindopmaak kan die
nog veranderen.

De LibreOffice-render gebruikt fontsubstitutie (het geïsoleerde profiel ziet de
gebruikersfonts niet), dus regelafbrekingen en paginatelling kunnen in Word met echte
Avenir nét anders vallen. Laat bij een tweepagina-doel daarom zichtbare ruimte over
onderaan beide pagina's en laat Kevin de telling in Word bevestigen. Stuur de lengte met
beeldbreedtes; gebleken bruikbaar: 240 tot 320 px voor uitsneden.

Wanneer afbeeldingen te groot worden geplaatst, zijn expliciete breedteattributen in
Markdown betrouwbaarder dan een algemene DPI-instelling. Gebruik kale pixels (zie ook
`schrijfstijl.md`): Pandoc rekent met 96 dpi, en eenheden zoals `4in` breken de
weergave in Markdown Preview Enhanced:

```markdown
![Beschrijving](afbeeldingen/scherm.png){width="300"}
```

## Avenir in Word-export

Dit is een historische bevinding uit de stageomgeving, alleen relevant als de
actuele opdracht dezelfde lokaal beschikbare fonts gebruikt. Deze portfolio bevat
geen fontbestanden en schrijft het gebruik ervan niet voor.

Let bij Word-bestanden met Avenir Next LT Pro op de basisstijl, anders toont Microsoft Word
alle tekst vet terwijl een PDF uit LibreOffice er normaal uitziet door fontsubstitutie.

Belangrijk bij de lokaal geïnstalleerde OTF-bestanden (gecontroleerd 2026-06-22): de
familienaam `Avenir Next LT Pro` is dubbelzinnig. Het is de typografische familie (name ID
16) die naast de Regular ook de Demi-, Bold- en Condensed-snede bevat. Word valt daardoor
terug op de Demi-snede (gemarkeerd als Bold) en LibreOffice/fontconfig op de Condensed.
Beide geven de verkeerde weergave.

Zet daarom `Normal` en gewone bodytekst op de exacte snede-naam **`AvenirNext LT Pro
Regular`** (de RIBBI-familie, name ID 1; let op: `AvenirNext` zonder spatie). Die lost in
zowel Word als fontconfig op naar de echte Regular, en vet binnen die familie valt netjes
op de Demi-snede. Gebruik dezelfde naam voor de thema-fonts (`majorFont`/`minorFont`) in
`word/theme/theme1.xml`.

Gebruik vet alleen via echte bold-opmaak of headingstijlen. Controleer bij een
reference-doc uit een oudere export daarom altijd `word/styles.xml` voordat je een
opleverversie maakt.

## Ommezijde-cue bij dubbelzijdige handleidingen

Gebruik `Zie ommezijde.` als eerste-pagina-footer wanneer een handleiding bewust als
dubbelzijdig blad wordt opgemaakt. Zet de cue niet als gewone bodytekst onderaan de
voorzijde, want kleine verschillen in font, marge of renderer kunnen haar laten zweven of
extra inhoud onder de cue plaatsen.

Laat de Markdownbron wel de inhoudelijke voorkant en achterkant scheiden met een expliciete
DOCX-paginabreuk. Plaats de cue pas in de Word-opmaaklaag of reference-doc als
first-page footer, zodat ze onderaan de voorzijde blijft staan en niet op pagina 2
terugkomt.
