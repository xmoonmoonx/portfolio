---
status: draft
owner: Kevin
last-reviewed: 2026-07-06
source-confidence: verified-locally
---

Op 2026-07-06 op `source-confidence: verified-locally` gezet: hoofdroute, besturing,
eerste start (MDM en niet-MDM), afsluiten en persistentie zijn lokaal geverifieerd.
Open: frisse-ogen-test en review door Elze.

Oplevering 2026-07-06: `tilt-brush-open-brush-handleiding-v1.pdf` (getrackt snapshot)
aangeboden aan Elze ter review.

# Projectnotities Tilt Brush / Open Brush

AI-gegenereerd concept zonder inhoudelijke controle per applicatie door Kevin. Behandel
iedere claim als onbevestigd totdat de lokale testronde is doorlopen.

## Bronnen

- Meta Store pagina, geraadpleegd op 2026-06-19: appnaam `Tilt Brush`, Meta Quest
  productpagina aanwezig.
- Open Brush website, geraadpleegd op 2026-06-19: Open Brush is een community-geleide
  voortzetting van Tilt Brush en laat gebruikers in 3D-ruimte schilderen.
- Open Brush documentatie, geraadpleegd op 2026-06-19: bevat gebruikersdocumentatie, maar
  noemt zichzelf nog werk in uitvoering.
- `../README.md` en `../SKILL.md`
- `../../handleidingen-overzicht.md`
- `_context/decisions.md`, via repo-root

## Lokale testlijst

- [x] Een TS Quest 3S heeft de app (Kevin, 2026-07-03). Getest op een tweede 3S via een
  account met bestandsoverdracht; de app is gratis.
- [x] Appnaam op de tegel: `Open brush - 3D painting` (gecheckt 2026-07-03 op de
  MDM-3S; waarschijnlijk identiek op de andere MDM-headsets). De variant is dus Open
  Brush, niet Tilt Brush.
- [x] Geteste headset: Quest 3S (2026-07-03).
- [x] De app start standalone, zonder PC Link (2026-07-03).
- [x] Eerste start op een MDM-headset gecheckt (2026-07-06): zelfde tegelnaam, geen
  inlog- of cloudprompts. Bij het starten verschijnt een menu bij de palethand: links
  `New Sketch`, rechts `Your Sketches` met bewaard werk, plus een tab met uitgelichte
  tekeningen van anderen.
- [x] Persistentie gecheckt (2026-07-06): bij het opstarten kom je niet in de vorige
  tekening maar in een menuomgeving (een decor-tekening van de app zelf) met het
  startmenu bij de palethand. Onbewaard werk wordt niet automatisch opgeslagen; alleen
  expliciet opslaan zet werk in `Your Sketches`. Een student begint dus vanzelf leeg;
  dit bevestigt het besluit om bewaren niet te noemen.
- De startstap in de handleiding is weer stellig geformuleerd: bij een verse start is
  het menu er altijd. De eerdere twijfel ging over het menu tijdens een sessie, niet
  bij de start.
- De ingebouwde tutorial vereist een instelling plus een herstart van de app; bewust
  niet in de handleiding, te veel gedoe (Kevin, 2026-07-06).
- Kandidaat voor de handleiding: één regel die naar de uitgelichte tekeningen van
  anderen wijst als inspiratie. Eerst de labelnaam van die tab noteren en checken of
  het menu ook tijdens een sessie te openen is.
- Kevin schrapte op 2026-07-06 zelf de sectie `Als tekenen lastig voelt`; verdere trim
  richting Elzes compacte format.
- Trim 2026-07-06 (Kevin vond de secties neerbuigend): `Eerste tekening` ingekort tot
  drie stappen met alleen het medium-specifieke (om je werk heen lopen, grip-schalen en
  erdoorheen lopen); de knutseljuf-details (pijl, ster, "verander de kleur") zijn weg.
  `Samen bespreken` is geschrapt: de vragen waren precies het type schoolse opdracht
  dat `schrijfstijl.md` afraadt, en de zorgkoppeling is bij een tekensandbox dun. HPL
  houdt zijn `Samen bespreken` wel; daar zijn de vragen inhoudelijk (motoriek,
  begeleidersobservatie).
- [x] Palethand: standaard links. Wisselen kan via het tandwiel-icoon (instellingen) in
  het menu onder het palet (2026-07-03).
- [x] Palet: panelen heten `Brushes` en `Color Picker` (Engelse UI). Gereedschapspaneel
  bevat gum, undo en redo als iconen. Undo en redo zitten ook op de knoppen van de
  palethand: onderste knop (X links / A rechts) is undo, bovenste (Y links / B rechts)
  is redo (2026-07-03).
- [x] Penseelgrootte: thumbstick van de tekenhand links-rechts. Paletpanelen wisselen:
  thumbstick van de palethand links-rechts (2026-07-03).
- [x] Beide grip-knoppen vasthouden: tekening verplaatsen en schalen, zodat je niet
  hoeft te lopen (2026-07-03).
- [x] Afsluiten via het Quest-menu is schoon; geen account-, bewaar- of exportprompts
  (2026-07-03).
- [x] `Eerste tekening` klopt met de praktijk: op 2026-07-06 herschreven naar wat Kevin
  in de testsessies daadwerkelijk deed (trigger rechts, palet links, lopen, grip-schalen).
- [x] Vrije ruimte: staand werkbaar op een kleine plek dankzij grip-verplaatsen, maar
  rondlopen en door je tekening lopen is juist wat dit medium nieuw maakt; 3 bij 3 meter
  voegt echt toe (Kevin, 2026-07-03).
- [ ] Laat iemand zonder ervaring een eerste 3D-tekening maken met de draft.

Overige bevindingen 2026-07-03:

- Onder het palet hangt een boek-icoon; aanwijzen opent een ringmenu met onder meer
  opslaan, ster, prullenbak, upload, tandwiel (instellingen) en een medaille-icoon dat
  wisselt tussen `Beginner Mode` en `Advanced Mode` (tooltips gezien). De app start
  vermoedelijk in beginner mode; de handleiding noemt de modi bewust niet.
- Advanced mode toont extra panelen zoals `Sky`, `Fog` en lichtkleur.
- De UI is Engels; labels als `Brushes` en `Color Picker` zijn letterlijk zo gezien.

## Herschrijving 2026-07-03

Besloten met Kevin: het hybride Elze-format (zoals bij Hand Physics Lab) wordt nu al
toegepast, vóór de lokale test. De inhoud blijft `source-confidence: unverified`.

- Structuur volgt Elzes VR-huisstijl: titel `VR-bril: ...`, `Benodigdheden`, haar vaste
  opstart-boilerplate, korte verkennings- en bespreeksectie.
- De `Basisbediening`-tabel is verwijderd. Zes rijen die allemaal [UNCERTAIN] waren en
  niets leerden ("Kies een kleur op het palet") zijn vervangen door één regel over palet-
  en tekencontroller plus één verzamelmarkering. Exacte labels komen terug na de lokale
  test.
- De bewaarvraag ([TODO: check with Elze] hieronder) is uit de gebruikersversie gehaald;
  de handleiding noemt opslaan niet totdat het beleid bekend is.
- Reflectievragen teruggebracht van drie schoolse naar twee concrete.

Besluiten later op 2026-07-03 (Kevin):

- De handleiding beschrijft alleen 'Open Brush' en noemt de app open source. Het
  Tilt Brush-verleden blijft uit de gebruikersversie; titel is nu `VR-headset: Open
  Brush` ("headset" in plaats van "bril" is een repo-brede woordkeuze van Kevin,
  2026-07-03).
  De controle welke naam op de tegel van de TS-headset staat blijft hieronder open, net
  als de naamvraag richting het Excel-overzicht.
- `Stoppen` benoemt nu concreet de Meta-knop op de rechtercontroller om het Quest-menu
  te openen.
- Eerstvolgende stap: de basisbediening lokaal doorlopen (palet- en tekenhand, labels
  voor penseel, kleur, grootte, ongedaan maken en wissen) en dan de verzamelmarkering in
  de handleiding oplossen.

## Beeldplan

Acht screenshots gemaakt op 2026-07-03 (Quest 3S, account met bestandsoverdracht; de
meeste headsets met Open Brush zitten in de MDM en blokkeren overdracht). Kevin had
moeite met fotograferen in de donkere omgeving; sommige shots zijn onduidelijk.

Inhoudscriterium (2026-07-06, na vraag van Kevin): een beeld hoort bij een handeling of
begrip in de tekst, zoals bij HPL. Losse UI-plaatjes zijn decoratie.

In de handleiding geplaatst:

- `palet-brushes-uitsnede.jpg` (strak gecropte, licht opgehelderde uitsnede van het
  origineel): toont wat "het palet" is, verankerd aan de Besturen-tekst over panelen en
  `Brushes`.

Verwijderd uit de handleiding (2026-07-06): `palet-gereedschap-uitsnede.jpg`. De tekst
noemt het gereedschapspaneel nergens (undo en redo lopen via de controllerknoppen),
dus het beeld leerde niets; blijft in reserve.

Aanvulling 2026-07-06: twee nieuwe shots gemaakt, gecropt en geplaatst. Kevin vond de
eerste crops te strak; ruimer gecropt, en het brede palet-plus-menu-beeld vervangt het
losse `Brushes`-beeld (dat blijft in reserve).

- `startmenu-uitsnede.jpg`: het startmenu met `New Sketch` en de galerij `All Sketches`
  (tooltip: "All Sketches, From Icosa Gallery"), bij stap 5. Daarmee is het label van
  de galerijtab bekend en is de geparkeerde inspiratieregel toegevoegd aan de
  handleiding.
- `palet-en-menu-uitsnede.jpg`: het palet met daaronder de controller en het ringmenu
  met `Settings` aangewezen; één beeld voor "het palet" en de handen-wisselen-regel.

Nog gewenst:

- Eventueel één payoff-shot: een echte tekening die in de ruimte hangt, bij de intro of
  `Eerste tekening`. Kan alleen op een headset met bestandsoverdracht.

In reserve:

- `palet-color-picker.jpg`: het paneel `Color Picker` met kleurenwiel en schuif.
- `grip-schalen-mens.jpg` en `grip-schalen-olifant.jpg`: het schalen met beide
  grip-knoppen. Het icoon op de schaalbalk toont hoe groot je zelf bent ten opzichte
  van de tekening: mens = mensgroot, olifant = je bent heel groot vergeleken met de
  tekening. Donkere beelden; concept staat als tekst in de handleiding.
- `menu-advanced-mode.jpg` en `menu-beginner-mode.jpg`: het ringmenu met de
  moduswissel; bewust niet in de handleiding.
- `penseel-grootte-ring.jpg`: de rode ring rond de penseelpunt is de groottevoorvertoning
  bij het thumbstick-gebaar (bevestigd door Kevin), maar het beeld is te onduidelijk voor
  de handleiding.

Nog gewenst: geen. Het beginscherm-shot uit het oude plan vervalt; de omgeving is te
donker om iets te tonen.

## Open vragen

- [TODO: check with Elze] Moet de handleiding `Tilt Brush` blijven heten omdat dat in het
  Excel-overzicht staat, of moet de lokale appnaam leidend worden?
- [UNCERTAIN: verify locally] Welke variant staat op de headset.
- Opgelost 2026-07-03 (Kevin): bewaren wordt niet genoemd in de handleiding. Studenten
  mogen aannemen dat werk wordt weggegooid; tijdelijk uitproberen is de norm.
