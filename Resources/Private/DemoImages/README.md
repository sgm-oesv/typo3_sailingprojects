# Demo-Bilder

Platzhalter-Bilder zum Hochladen in die Dateiliste (FAL), z. B. nach
`fileadmin/demo/`:

| Datei | Maß | Zweck |
|---|---|---|
| `person-male.jpg` | 600 × 800 (hochformat) | Portrait Person männlich (Membership) |
| `person-female.jpg` | 600 × 800 (hochformat) | Portrait Person weiblich (Membership) |
| `project-logo.png` | 600 × 600 | Projektlogo |
| `title-image-2000px.jpg` | 2000 × 1125 | Titelbild Projekt (2000 px breit) |
| `header-image-980px.jpg` | 980 × 400 | Header-Bild Detailseite (980 px breit) |
| `sponsor-01-portrait.jpg` … `sponsor-12-landscape.jpg` | 480 × 640 bzw. 640 × 480 | 12 Sponsorenlogos, verschiedene Farben/Gestaltungen, abwechselnd hoch-/querformat |

Hinweis: `sys_file` UID 1–10 sind bereits belegt – neu hochgeladene Dateien bekommen
eine UID **ab 11**. Wenn die Demo-Bilder in `demo-seed.sql` verwendet werden sollen,
die `uid_local`-Werte der `sys_file_reference`-Einträge entsprechend anpassen.
