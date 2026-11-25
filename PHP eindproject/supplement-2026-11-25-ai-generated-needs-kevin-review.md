---
status: draft
owner: Kevin
last-reviewed: 2026-11-25
source-confidence: unverified
---

# Aanvulling bij het PHP project van 25 november 2026

> AI-gegenereerd verslag, nog door Kevin na te lezen. De controles hieronder zijn
> tijdens de portfolio-opbouw door de AI-assistent uitgevoerd, niet tijdens de
> oorspronkelijke schoolopdracht.

De kernfuncties van de blog werkten tijdens een beperkte browsercontrole. Het opnieuw
installeren bracht wel ontbrekende setupstappen en onderhoudspunten aan het licht.
Deze aanvulling bewaart die latere bevindingen naast het oorspronkelijke project.
De broncode, lockfile en oorspronkelijke documentatie zijn hiervoor niet gewijzigd.

## Wat is gecontroleerd

De assistent gebruikte een tijdelijke projectkopie en een aparte database, uitsluitend
lokaal bereikbaar. De databaseconfiguratie werd alleen in die kopie aangepast. Ook
het vaste URL-pad moest worden aangepast om de site op een andere locatie met de
juiste styling te draaien. De editorproeven gebruikten de aanwezige lokale
TinyMCE-browserbestanden. Het resultaat is dus geen bewijs dat de oorspronkelijke
installatie-instructies zonder aanvulling voldoende zijn.

Na die aanpassingen werkten:

- inloggen met twee demoaccounts, een bericht publiceren en de titel wijzigen;
- een gastreactie plaatsen en die als andere auteur modereren met een zichtbare reden;
- blokkeren van de bewerkpagina voor een andere auteur, en doorsturen naar login
  wanneer niemand ingelogd was;
- zoeken op een bekende titel en wisselen naar de Nederlandse interface.

De bekeken zoekpagina bleef bruikbaar bij een browserbreedte van 390 pixels. Dit was
geen volledige regressietest: onder meer paginering, alle sorteringen, blacklist-
randgevallen en de volledige rechtenmatrix zijn niet opnieuw doorlopen. De test
gebruikte PHP 8.2.4 en MariaDB 10.4.28; dit zijn historische lokale versies, geen advies
voor een nieuwe installatie. Het schema noemt MariaDB 10.5 of hoger.

## Aanvullingen op de installatieuitleg

Lees de [oorspronkelijke README](25-eindopdracht-php/README.md) met deze punten erbij:

| Onderdeel | Bevinding en benodigde aanvulling |
| --- | --- |
| URL-pad | `public/index.php` bevat op twee plekken het oorspronkelijke XAMPP-pad. Alleen `public/` als webroot kiezen is daardoor onvoldoende. Bij gebruik vanaf de domeinroot moesten beide waarden in de testkopie leeg worden gemaakt. |
| Editorbestanden | De templates verwachten TinyMCE onder `public/js/tinymce/`. Die map is Git-ignored. Composer installeert het pakket onder `vendor/`; een kopieer- of assetstap naar de publieke map ontbreekt in de instructies. Zonder de lokale kopie gaf de browser `tinymce is not defined`. |
| Database | `schema.sql` maakt zelf database `blog` aan. Laad daarna `seed.sql` en `seed-posts.sql`, eenmalig in een lege testomgeving. Het zijn geen herhaalbare reset- of migratiescripts. |
| Configuratie | De opgeslagen verbinding gebruikt lokaal `root` zonder wachtwoord. Een nieuwe installatie heeft passende eigen databasegegevens nodig. De demoaccounts staan in `database/seed.sql`. |
| Webserver | De vereiste PHP-extensies en concrete serverconfiguratie moeten explicieter worden beschreven. Bij Apache is werkende rewrite-configuratie nodig voor de meegeleverde `.htaccess`. |
| Optionele hooks | Niet nodig om de blog te proberen. De installer wijzigt de hookinstelling van de omvattende Git-repository, hier de portfolio. |

Dit is een verslag van ontbrekende stappen, nog geen vervangende, volledig geteste
installatiehandleiding.

## Onderhoud en beveiliging

Er zijn drie afzonderlijke onderwerpen:

**PHP-runtime.** PHP publiceerde op 21 oktober 2026 kritieke fixes voor
CVE-2026-109618 en CVE-2026-109619. Op 19 november volgden verdere securityreleases,
waaronder PHP 8.2.36 en 8.5.13. De aangetroffen lokale versies 8.2.4 en 8.5.3 zijn ouder.
Een nieuwe installatie moet een actueel gepatchte runtime gebruiken; Composer werkt
de PHP-runtime zelf niet bij. Zie de [officiële PHP-releaseberichten](https://www.php.net/archive/2026.php).

**Dependencies.** De audit van de lockfile op 25 november meldde advisories voor
TinyMCE 8.3.2 en Twig 3.23.0. Een overeenkomst op versienummer bewijst nog niet dat
elk aanvalspad in deze applicatie bereikbaar is. Veel Twig-meldingen gaan over
sandboxing of onbetrouwbare templates; de app gebruikt eigen templates. De losse
TinyMCE-kopie in de publieke map moet bij een update ook worden meegenomen.

**Eigen applicatiecode.** De postverwijderroute accepteert ook GET-verzoeken. In de
formulieren en muterende handlers is geen CSRF-tokencontrole aangetroffen. De login
zet de gebruiker in de sessie zonder de sessie-ID te vernieuwen. Dit zijn afzonderlijke
verbeterpunten die niet verdwijnen door alleen PHP of dependencies bij te werken.
Deze review heeft geen werkende aanval aangetoond en is geen volledige security-audit.

Een kleiner presentatieprobleem: de bevestigingspagina voor reactiemoderatie toont
de opgeslagen HTML-tags letterlijk. De uiteindelijke vervangende melding werkte wel.

## Status en mogelijke vervolgstappen

De bevindingen zijn vastgelegd, niet gerepareerd. Een volgende onderhoudsronde kan de
installatie reproduceerbaar maken, runtime en dependencies actualiseren en de
muterende routes beveiligen, gevolgd door nieuwe tests. Zulke wijzigingen horen
herkenbaar als onderhoud na de schoolopdracht in Git te staan.

De bestaande [projecttoelichting](README-ai-generated-needs-kevin-review.md) beschrijft
mijn oorspronkelijke aanpak. Dit supplement maakt zichtbaar wat bij het opnieuw
bekijken voor het portfolio aan het licht kwam.
