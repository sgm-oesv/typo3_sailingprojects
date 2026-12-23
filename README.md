# Sailing Projects (sailingprojects)

TYPO3-Extension zur Pflege von Segelprojekten/Teams im Backend und für schlichte
Frontend-Ausgaben. Kompatibel mit TYPO3 v13 und v14, ohne Zusatz-Extensions.

## Datenmodell

**Projekt** (`tx_sailingprojects_domain_model_project`)

- Projekttitel, URL-Slug (automatisch aus dem Titel, für lesbare URLs)
- Projektkurbeschreibung (reiner Text, max. 160 Zeichen)
- Projektlangbeschreibung (RTE)
- Projektdauer (Anfangs-/Enddatum)
- Auswahl Binnen (0) / Hochsee (1)
- Featured-Flag (für Slider-/Featured-Ausgabe)
- Projektlogo, Projekttitelfoto, Seitenheader-Bild, Sponsorenlogos (FAL, Mehrfachauswahl)
- Max. Personenanzahl on Board, Projekt-Kontaktdaten
- Kategorien (Core sys_category, Mehrfachauswahl) — werden auf der Detailseite an das
  News-List-Modul (EXT:news, Plugin Pi1) übergeben (`lib.sailingprojectsNews`), sodass
  passende News unter „News about this project" ausgegeben werden
- Regattaergebnisse als Inline-Datensätze: Veranstaltungstitel, Land (3-Letter-Code,
  Großbuchstaben), Datum von/bis, Platzierung, Teilnehmende, Link zum Ergebnis,
  Link zur Regatta, Ergebnisupload (Datei), Kurzbericht
- Projektwebseite, Tracking-URL, Projekt-Video (YouTube-Link)
- Bootsname, Bootstyp, Bootsbeschreibung (RTE)
- Boots-Skizzen und Yacht-Aufnahmen als eigene FAL-Galerie mit Lightbox in der Detailansicht
- Social-Media-Links: YouTube, Facebook, Instagram, LinkedIn
- Home-Base (Textfeld)
- Projektleiter (Mehrfachauswahl aus den Teammember-Personendatensätzen)
- Projektmitglieder (Inline-Datensätze, je Mitglied FE-User + Beginn-/Enddatum)
- Ähnliche Projekte (Mehrfachauswahl aus bestehenden Projekten)

**Project Member** (`tx_sailingprojects_domain_model_member`): reiner Personendatensatz
ohne Projektbezug — Vorname, Nachname, OeSV-ID, World-Sailing-ID. Es werden bewusst keine
FE-User-Datensätze verknüpft.

**Membership** (`tx_sailingprojects_domain_model_membership`): Relationsdatensatz, der
Projekt + Project Member verbindet mit Zusatzdaten: Spitzname im Projekt, Portrait-Foto
(in der Projekt-Relation), Beginndatum, Enddatum, Projektaufgabe(n). Wird inline am Projekt
gepflegt und kann zusätzlich standalone im Listenmodul angelegt werden.

**Regattaergebnis** (`tx_sailingprojects_domain_model_result`): siehe Projekt oben.

Die Datensätze werden im Backend über das Listenmodul im gewünschten Sysfolder gepflegt.

## Installation

**Composer-Modus (empfohlen):** Extension als VCS-/Path-Repository einbinden und
`composer require sgm-oesv/sailingprojects:*@dev` (Branch `vibe/sailingprojects-initial-a19498`)
bzw. nach dem TER-Release `composer require sgm-oesv/sailingprojects`.

**Classic Mode (TYPO3 v14.3):** ZIP direkt aus GitHub funktioniert nicht, weil GitHub das
Verzeichnis selbst in das Archiv packt – TYPO3 v14 entpackt das ZIP 1:1 und erwartet die
`composer.json` an der Wurzel des Archivs (siehe `ZipService::extract()` /
`FileHandlingUtility::enrichComposerJsonWithComposerCapableFields()` im Core). Fertig
gepacktes Archiv siehe Release **v1.0.0-beta1** (`sailingprojects_1.0.0-beta1.zip`). Zum
Selberpacken:

```bash
# Inhalt (nicht den Ordner selbst) packen und nach <extension-key>_<version>.zip benennen
cd typo3_sailingprojects-vibe-sailingprojects-initial-a19498
zip -r ../sailingprojects_1.0.0-beta1.zip . -x '.git/*'
```

Dann `sailingprojects_1.0.0-beta1.zip` im Extension Manager unter „Get Extensions → Upload"
hochladen. Ab TYPO3 v14.2 werden Titel, Version und Constraints aus der `composer.json`
 gelesen (`extra.typo3/cms.version`, `extra.typo3/cms.Package.providesPackages` sind gesetzt).

1. Extension installieren und aktivieren.
2. Pro Content-Element im Tab „Plugin-Einstellungen" (FlexForm) einstellen:
   **Storage-PID** (UID des Sysfolders mit den Projekt-Datensätzen, 0 = alle Seiten) und
   **Detail-Seite** (UID der Seite mit dem ProjectDetail-Element — alle Projekt-Links
   zeigen dorthin, lesbare URLs `/projekt/{slug}`; 0 = aktuelle Seite).
2. Im Site-Set der gewünschten Website das Set **„Sailing Projects"**
   (`sgm-oesv/sailingprojects`) auswählen. Dadurch werden TypoScript und Routing geladen.
   *Alternativ ohne Site-Set:* `Configuration/TypoScript/constants.typoscript` und
   `setup.typoscript` manuell im Template der Website inkludieren.
3. Datenbank-Schema aktualisieren (Installtool bzw. `bin/typo3 database:updateschema`).
4. Teammember-Datensätze anlegen (Person mit OeSV-ID / World-Sailing-ID), damit
   Mitglieder und Projektleiter ausgewählt werden können.

## Frontend-Plugins

Inhaltselemente im Wizard unter dem eigenen Tab **„Sailing Projects"** (via `ExtensionUtility::registerPlugin()` mit Gruppe `sailingprojects` in `Configuration/TCA/Overrides/tt_content.php`; nach der Installation Caches leeren!):

| Inhaltselement (CType) | Plugin / Action | Zweck |
|---|---|---|
| Sailingprojects – Project (`sailingprojects_project`) | `Project::list` | Liste aller Projekte mit JS-Live-Suche (ohne Seitenaufruf), Bereichsfilter und umschaltbarer Tabellen-/Kachelansicht |
| Sailingprojects – ProjectDetail (`sailingprojects_projectdetail`) | `Project::detail` | Detailseite eines Projekts inkl. „Ähnliche Projekte" und „Andere Projekte der Teammitglieder" |
| Sailingprojects – ProjectSlider (`sailingprojects_projectslider`) | `Project::slider` | Slider mit gefeatureten Projekten (Fallback: neueste Projekte), Pfeil-Navigation, verlinkt auf Detail |
| Sailingprojects – ProjectFeatured (`sailingprojects_projectfeatured`) | `Project::featured` | Ein gefeaturetes Projekt mit mehr Infos und Verlinkung auf die Detailseite |
| Sailingprojects – OeSV-Kader (`sailingprojects_projectoesvkader`) | `Project::oesv` | Kachelansicht (Tile view) ohne Umschaltung zum List-View; Projekttypen über FlexForm-Checkboxen wählbar |

## Lesbare URLs (Routing) – Detail: /projekt/{slug}/

Route-Enhancer gehören in die **Site-Konfiguration (config.yaml)**, nicht ins TypoScript.
Zwei Wege:

1. **Site-Set nutzen (ab TYPO3 v14.1 automatisch):** Site-Abhängigkeit `sgm-oesv/sailingprojects`
   setzen – das Set liefert `route-enhancers.yaml` gleich mit (`/projekt/{slug}/`).
2. **Ohne Site-Set (z. B. bestehende Site):** Inhalt von
   `Resources/Private/Routing/route-enhancers.yaml` in die `config.yaml` der Site
   (Classic Mode: `typo3conf/sites/<site>/config.yaml`) unter `routeEnhancers:` einfügen.

- Detail-URLs: `/projekt/{slug}` (z. B. `/projekt/atlantik-ueberquerung-2025/`)
- Der Slug wird automatisch aus dem Projekttitel generiert und ist im Backend anpassbar.
- Alle Detail-Links (Liste, Kacheln, Slider, Featured, Lightbox) erzeugen dann automatisch die sprechende URL.
- Nach jeder Routing-Änderung: **Caches leeren** (Maintenance → „Flush TYPO3 and PHP caches").

## Styling

Bewusst schlicht: Für `h1`, `h2`, `p`, `a` etc. werden keine Stile mitgeliefert.
Nur layoutspezifische Klassen (`.sailingprojects-grid`, `.sailingprojects-slider`,
`.sailingprojects-table`, …) sind in `Resources/Public/Css/SailingProjects.css`
definiert; geladen werden sie site-set-unabhängig über `f:asset.css` / `f:asset.script` im Layout (`Resources/Private/Layouts/Default.html`).

## Listenansicht (Frontend)

- Der Titel kommt **nicht** aus dem Plugin, sondern aus dem Header des Content-Elements.
- **Tabellenansicht:** schlichte Tabelle; die Suche filtert per JavaScript live
  (ohne Seitenaufruf, `Resources/Public/JavaScript/List.js`). Sortierung optional per
  Klick auf die Tabellenheader. Jede Zeile hat einen Pfeil-Button zur Detailseite.
- **Kachelansicht:** Titelbild füllt die Kachel, Projektlogo liegt klein in der Ecke;
  bei MouseOver wechselt die Kachel auf das Logo. Darunter Titel, Kurzbeschreibung und
  ein Button „Projekt kennenlernen“ (deutsche Übersetzung in `locallang.de.xlf`).
- Die Suche funktioniert in beiden Ansichten.

## Demo-Daten und Demo-Bilder

- `Resources/Private/Sql/demo-seed.sql`: 15 Projekte (PID 9), 15 Personen (PID 10),
  Mitgliedschaften, Ergebnisse, FAL-Referenzen auf `sys_file` UID 1–10. Import z. B.:
  `mysql -u USER -p DB < typo3conf/ext/sailingprojects/Resources/Private/Sql/demo-seed.sql`
- `Resources/Private/DemoImages/`: Dummy-Bilder (Personen m/w hochformat, Projektlogo,
  Titelbild 2000 px, Header-Bild 980 px, 12 Sponsorenlogos hoch-/querformat). Zum
  Hochladen nach `fileadmin/` (z. B. `fileadmin/demo/`); neue `sys_file`-UIDs beginnen
  nach der höchsten vorhandenen UID (bei dir: ab 11).
