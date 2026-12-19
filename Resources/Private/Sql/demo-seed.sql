-- ============================================================================
-- sailingprojects: Demo-Seed-Daten (FIKTIV!)
-- Österreichisch angehauchte Segelprojekte der letzten 30 Jahre (1995-2025),
-- Personen, Projekt-Mitgliedschaften und Regattaergebnisse.
-- Alle Namen/IDs sind frei erfunden.
--
-- Import (klassisch):   mysql -u USER -p DATENBANK < demo-seed.sql
--   oder im Backend:    phpMyAdmin / Adminer -> Import
--
-- WICHTIG vorher anpassen:
--   * Ersetze die Konstante PID (unten) durch die UID deines Sysfolders.
--   * FAL-Bilder (logo, title_image, header_image, sponsors, portrait,
--     result_file) sind auf 0 gesetzt. Zum Verknüpfen siehe der kommentierte
--     Block am Ende (sys_file_reference) - Asset-UID einsetzen.
-- ============================================================================

SET @pid = 42; -- TODO: UID des Sysfolders, in dem die Datensätze landen sollen

-- ----------------------------------------------------------------------------
-- Projekte (tx_sailingprojects_domain_model_project)
-- area: 0 = Binnen, 1 = Hochsee; featured: 0/1
-- video_url/website/tracking_url/social_* : Beispiel-Links (anpassbar)
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_project
    (uid, pid, tstamp, crdate, deleted, hidden, sorting, title, slug, short_description, description,
     start_date, end_date, area, featured, max_persons, contact,
     logo, title_image, header_image, sponsors, video_url, website, tracking_url, home_base,
     boat_name, boat_description, social_youtube, social_facebook, social_instagram, social_linkedin,
     leaders, members, results, similar_projects)
VALUES
(1, @pid, 1735689600, 1735689600, 0, 0, 1, 'Neusiedler See Rundfahrt', 'neusiedler-see-rundfahrt',
 'Klassische Rundfahrt auf dem Steppensee bei Starkwind.', '<p>Jedes Jahr im Fruehjahr: die Rundfahrt um den Neusiedler See.</p>',
 '1998-06-06', '1998-06-07', 0, 0, 6, 'Regattabüro Neusiedler See, Seeplatz 1, 7141 Podersdorf',
 0, 0, 0, 0, '', 'https://www.oesv.at', '', 'Podersdorf am See',
 'GER 1234', '<p>Folkeboot, 8 m, 6 Personen</p>', '', '', '', '',
 0, 0, 0, 0),
(2, @pid, 1735689600, 1735689600, 0, 0, 2, 'Wolfgangsee Challenge', 'wolfgangsee-challenge',
 'Berg- und Talfahrt auf dem Wolfgangsee.', '<p>Challenge-Regatta mit wechselnden Winden zwischen Falkenstein und St. Gilgen.</p>',
 '2003-05-17', '2003-05-18', 0, 0, 4, '',
 0, 0, 0, 0, '', 'https://www.wolfgangsee.at', '', 'St. Wolfgang',
 'AUT 5566', '<p>J/70</p>', '', '', '', '',
 0, 0, 0, 0),
(3, @pid, 1735689600, 1735689600, 0, 0, 3, 'Attersee Sprint Cup', 'attersee-sprint-cup',
 'Sprintwertung auf dem Attersee.', '<p>Kurze Bahnen, schnelle Entscheidungen.</p>',
 '2007-09-01', '2007-09-02', 0, 0, 4, '',
 0, 0, 0, 0, '', '', '', 'Attersee',
 'AUT 7788', '', '', '', '', '',
 0, 0, 0, 0),
(4, @pid, 1735689600, 1735689600, 0, 0, 4, 'Adria Trophy Kroatien', 'adria-trophy-kroatien',
 'Offshore-Regatta entlang der kroatischen Küste.', '<p>Von Rovinj nach Split, 120 sm bei Bora und Flaute.</p>',
 '2010-06-12', '2010-06-19', 1, 0, 6, 'regatta@example.org',
 0, 0, 0, 0, 'https://www.youtube.com/results?search_query=adria+trophy+sailing', '', '', 'Rovinj, Kroatien',
 'CRO 2210', '<p>Beneteau Oceanis 40</p>', '', '', '', '',
 0, 0, 0, 0),
(5, @pid, 1735689600, 1735689600, 0, 0, 5, 'Kroatien-Törn Hvar', 'kroatien-toern-hvar',
 'Inselhopping-Törn durch die kroatische Inselwelt.', '<p>Eine Woche Segeln von Insel zu Insel.</p>',
 '2013-07-06', '2013-07-13', 1, 0, 8, '',
 0, 0, 0, 0, '', 'https://www.example.org/toern', '', 'Split, Kroatien',
 'AUT 3312', '', '', '', '', '',
 0, 0, 0, 0),
(6, @pid, 1735689600, 1735689600, 0, 0, 6, 'Atlantiküberquerung ARC', 'atlantikueberquerung-arc',
 'Transatlantik im Rahmen des Atlantic Rally for Cruisers.', '<p>Von Las Palmas nach Santa Lucia, 2.700 sm.</p>',
 '2015-11-28', '2015-12-18', 1, 1, 5, 'atlantik@example.org',
 0, 0, 0, 0, 'https://www.youtube.com/results?search_query=atlantic+crossing+sailing+ARC', 'https://www.worldcruising.com', 'https://www.ship-tracking.example/arc2015', 'Las Palmas, Spanien',
 'AUT 4471', '<p> Bavaria 46 Cruiser</p>', 'https://www.instagram.com', '', 'https://www.linkedin.com',
 0, 0, 0, 0),
(7, @pid, 1735689600, 1735689600, 0, 0, 7, 'Neusiedler See Langstrecke', 'neusiedler-see-langstrecke',
 '24-Stunden-Regatta auf dem Neusiedler See.', '<p>Nonstop rund um den See.</p>',
 '2018-08-11', '2018-08-12', 0, 0, 5, '',
 0, 0, 0, 0, '', '', '', 'Podersdorf am See',
 'AUT 5590', '', '', '', '', '',
 0, 0, 0, 0),
(8, @pid, 1735689600, 1735689600, 0, 0, 8, 'Griechenland Inselhopping', 'griechenland-inselhopping',
 'Törn durch die Kykladen.', '<p>Meltemi-Segeln zwischen Naxos, Paros und Santorin.</p>',
 '2021-06-05', '2021-06-19', 1, 0, 6, 'griechenland@example.org',
 0, 0, 0, 0, 'https://www.youtube.com/results?search_query=greek+islands+sailing', '', '', 'Lavrio, Griechenland',
 'GRE 8812', '', '', '', '', '',
 0, 0, 0, 0),
(9, @pid, 1735689600, 1735689600, 0, 0, 9, 'Bodensee Rundfahrt', 'bodensee-rundfahrt',
 'Rund um den Bodensee bei wechselhaftem Wetter.', '<p>Bregenz - Romanshorn - Lindau - Bregenz.</p>',
 '2023-06-24', '2023-06-25', 0, 1, 6, '',
 0, 0, 0, 0, '', 'https://www.bregenzerfestspiele.at', '', 'Bregenz, Österreich',
 'AUT 9903', '<p>Dehler 38</p>', '', '', '', '',
 0, 0, 0, 0),
(10, @pid, 1735689600, 1735689600, 0, 0, 10, 'Karibik-Törn ARC 2024', 'karibik-toern-arc-2024',
 'Mit dem ARC über den Atlantik in die Karibik.', '<p>St. Lucia: Ankerbuchten, Rum Punch und Korallenriffe.</p>',
 '2024-11-30', '2025-01-15', 1, 1, 4, 'karibik2024@example.org',
 0, 0, 0, 0, 'https://www.youtube.com/results?search_query=caribbean+sailing+ARC', 'https://www.worldcruising.com', '', 'Mindelo, Kapverden',
 'AUT 1024', '<p>Lagoon 42 Katamaran</p>', '', '', 'https://www.instagram.com', '',
 0, 0, 0, 0);

-- ----------------------------------------------------------------------------
-- Personen / Project Member (tx_sailingprojects_domain_model_member) - FIKTIV
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_member
    (uid, pid, tstamp, crdate, deleted, sorting, first_name, last_name, oesv_id, world_sailing_id)
VALUES
(1, @pid, 1735689600, 1735689600, 0, 1, 'Anna', 'Musterfrau', 'AUT10001', 'AUTX1001A'),
(2, @pid, 1735689600, 1735689600, 0, 2, 'Lukas', 'Beispiel', 'AUT10002', 'AUTX1002B'),
(3, @pid, 1735689600, 1735689600, 0, 3, 'Sophie', 'Seglerin', 'AUT10003', 'AUTX1003C'),
(4, @pid, 1735689600, 1735689600, 0, 4, 'Max', 'Kapitaen', 'AUT10004', 'AUTX1004D'),
(5, @pid, 1735689600, 1735689600, 0, 5, 'Julia', 'Navigatorin', 'AUT10005', 'AUTX1005E'),
(6, @pid, 1735689600, 1735689600, 0, 6, 'Tobias', 'Steuermann', 'AUT10006', 'AUTX1006F'),
(7, @pid, 1735689600, 1735689600, 0, 7, 'Lena', 'Köchin', 'AUT10007', 'AUTX1007G'),
(8, @pid, 1735689600, 1735689600, 0, 8, 'Felix', 'Vorschiff', 'AUT10008', 'AUTX1008H'),
(9, @pid, 1735689600, 1735689600, 0, 9, 'Maria', 'Törnchefin', 'AUT10009', 'AUTX1009I'),
(10, @pid, 1735689600, 1735689600, 0, 10, 'Jonas', 'Techniker', 'AUT10010', 'AUTX1010J'),
(11, @pid, 1735689600, 1735689600, 0, 11, 'Clara', 'Social Media', 'AUT10011', 'AUTX1011K'),
(12, @pid, 1735689600, 1735689600, 0, 12, 'Paul', 'Wetterfrosch', 'AUT10012', 'AUTX1012L');

-- ----------------------------------------------------------------------------
-- Memberships (tx_sailingprojects_domain_model_membership): Projekt + Person + Zusatzdaten
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_membership
    (uid, pid, tstamp, crdate, deleted, sorting, project, member, nickname, portrait, start_date, end_date, tasks)
VALUES
(1, @pid, 1735689600, 1735689600, 0, 1, 1, 1, 'Cookie', 0, '1998-01-01', '1998-12-31', 'Proviant, gute Laune'),
(2, @pid, 1735689600, 1735689600, 0, 2, 1, 4, 'Käptn', 0, '1998-01-01', '1998-12-31', 'Skipper'),
(3, @pid, 1735689600, 1735689600, 0, 3, 1, 5, 'Navi', 0, '1998-06-01', '1998-06-30', 'Navigation'),
(4, @pid, 1735689600, 1735689600, 0, 1, 2, 4, 'Käptn', 0, '2003-01-01', '2003-12-31', 'Skipper'),
(5, @pid, 1735689600, 1735689600, 0, 2, 2, 6, 'Mr. Ruder', 0, '2003-05-01', '2003-05-31', 'Steuermann'),
(6, @pid, 1735689600, 1735689600, 0, 3, 2, 1, 'Anna', 0, '2003-01-01', '2003-12-31', 'Trimm'),
(7, @pid, 1735689600, 1735689600, 0, 1, 4, 2, 'Luki', 0, '2010-06-01', '2010-06-30', 'Navigator'),
(8, @pid, 1735689600, 1735689600, 0, 2, 4, 4, 'Käptn', 0, '2010-01-01', '2010-12-31', 'Skipper'),
(9, @pid, 1735689600, 1735689600, 0, 3, 4, 7, 'Köchin', 0, '2010-06-12', '2010-06-19', 'Verpflegung'),
(10, @pid, 1735689600, 1735689600, 0, 1, 6, 4, 'Käptn', 0, '2015-01-01', '2015-12-31', 'Skipper'),
(11, @pid, 1735689600, 1735689600, 0, 2, 6, 5, 'Navi', 0, '2015-11-01', '2015-12-31', 'Navigation, Wetter'),
(12, @pid, 1735689600, 1735689600, 0, 3, 6, 10, 'Diesel', 0, '2015-01-01', '2015-12-31', 'Technik'),
(13, @pid, 1735689600, 1735689600, 0, 4, 6, 11, 'Clara', 0, '2015-11-01', '2015-12-31', 'Dokumentation, Social Media'),
(14, @pid, 1735689600, 1735689600, 0, 1, 8, 9, 'Törnchefin', 0, '2021-06-01', '2021-06-30', 'Skipper'),
(15, @pid, 1735689600, 1735689600, 0, 2, 8, 3, 'Sailor Sophie', 0, '2021-06-05', '2021-06-19', 'Trimm, Manöver'),
(16, @pid, 1735689600, 1735689600, 0, 3, 8, 12, 'Wetterfrosch', 0, '2021-06-01', '2021-06-30', 'Wetterrouting'),
(17, @pid, 1735689600, 1735689600, 0, 1, 10, 9, 'Chefin', 0, '2024-11-01', '2025-01-31', 'Skipper'),
(18, @pid, 1735689600, 1735689600, 0, 2, 10, 8, 'Deckhand', 0, '2024-11-30', '2025-01-15', 'Leinen, Anker'),
(19, @pid, 1735689600, 1735689600, 0, 1, 9, 1, 'Anna', 0, '2023-06-01', '2023-06-30', 'Trimm'),
(20, @pid, 1735689600, 1735689600, 0, 2, 9, 4, 'Käptn', 0, '2023-01-01', '2023-12-31', 'Skipper');

-- Zähler-Spalten auf Projekt aktualisieren (members, leaders, results)
UPDATE tx_sailingprojects_domain_model_project p
SET members = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_membership m WHERE m.project = p.uid AND m.deleted = 0);

-- ----------------------------------------------------------------------------
-- Regattaergebnisse (tx_sailingprojects_domain_model_result)
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_result
    (uid, pid, tstamp, crdate, deleted, sorting, project, event_title, country, start_date, end_date,
     placing, participants, result_url, regatta_url, result_file, report)
VALUES
(1, @pid, 1735689600, 1735689600, 0, 1, 1, 'Neusiedler See Rundfahrt 1998', 'AUT', '1998-06-06', '1998-06-07',
 '3.', 'Anna Musterfrau, Max Kapitaen, Julia Navigatorin', 'https://www.example.org/results/nsr1998', 'https://www.example.org/regatta/nsr1998', 0, 'Starkwind, schneller Lauf.'),
(2, @pid, 1735689600, 1735689600, 0, 1, 2, 'Wolfgangsee Challenge 2003', 'AUT', '2003-05-17', '2003-05-18',
 '1.', 'Max Kapitaen, Tobias Steuermann, Anna Musterfrau', '', 'https://www.example.org/regatta/wsc2003', 0, ''),
(3, @pid, 1735689600, 1735689600, 0, 1, 4, 'Adria Trophy 2010', 'CRO', '2010-06-12', '2010-06-19',
 '2.', 'Lukas Beispiel, Max Kapitaen, Lena Köchin', 'https://www.example.org/results/adria2010', 'https://www.example.org/regatta/adria2010', 0, 'Bora-Nächte, Flaute vor Split.'),
(4, @pid, 1735689600, 1735689600, 0, 1, 6, 'Atlantic Rally for Cruisers 2015', 'CPV', '2015-11-28', '2015-12-18',
 '12.', 'Max Kapitaen, Julia Navigatorin, Jonas Techniker, Clara Social Media', 'https://www.example.org/results/arc2015', 'https://www.worldcruising.com', 0, '21 Tage auf dem Atlantik.'),
(5, @pid, 1735689600, 1735689600, 0, 1, 7, 'Neusiedler See Langstrecke 2018', 'AUT', '2018-08-11', '2018-08-12',
 '5.', '', '', '', 0, ''),
(6, @pid, 1735689600, 1735689600, 0, 1, 8, 'Kykladen Cup 2021', 'GRE', '2021-06-05', '2021-06-12',
 '1.', 'Maria Törnchefin, Sophie Seglerin, Paul Wetterfrosch', 'https://www.example.org/results/kykladen2021', '', 0, 'Meltemi bis 7 Bft.'),
(7, @pid, 1735689600, 1735689600, 0, 1, 9, 'Bodensee Rundfahrt 2023', 'AUT', '2023-06-24', '2023-06-25',
 '4.', 'Anna Musterfrau, Max Kapitaen', '', 'https://www.example.org/regatta/bsr2023', 0, ''),
(8, @pid, 1735689600, 1735689600, 0, 1, 10, 'Atlantic Rally for Cruisers 2024', 'CPV', '2024-11-30', '2024-12-20',
 '8.', 'Maria Törnchefin, Felix Vorschiff', 'https://www.example.org/results/arc2024', 'https://www.worldcruising.com', 0, 'Gute Überfahrt, 19 Tage.');

UPDATE tx_sailingprojects_domain_model_project p
SET results = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_result r WHERE r.project = p.uid AND r.deleted = 0);

-- ----------------------------------------------------------------------------
-- Projektleiter (MM) und aehnliche Projekte (MM)
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_project_leaders_mm (uid_local, uid_foreign, sorting) VALUES
(1, 4, 1), (2, 4, 1), (4, 4, 1), (6, 4, 1), (9, 4, 1), (8, 9, 1), (10, 9, 1);

UPDATE tx_sailingprojects_domain_model_project SET leaders = 1 WHERE uid IN (1, 2, 4, 6, 8, 9, 10);

INSERT INTO tx_sailingprojects_domain_model_project_similar_projects_mm (uid_local, uid_foreign, sorting) VALUES
(1, 7, 1), (7, 1, 1), (4, 5, 1), (5, 4, 1), (6, 10, 1), (10, 6, 1), (8, 4, 1);

UPDATE tx_sailingprojects_domain_model_project SET similar_projects = 1 WHERE uid IN (1, 4, 5, 6, 7, 8, 10);

-- ----------------------------------------------------------------------------
-- FAL-Bilder verknüpfen (V Vorlage - Asset-UID einsetzen!)
-- Bild-Spalten sind oben bewusst 0. Zum Befüllen z. B.:
--
--   UPDATE tx_sailingprojects_domain_model_project
--      SET title_image = (SELECT COUNT(*) + 1000 FROM sys_file_reference) ...
--
--   Sauberer Weg pro Bild: sys_file_reference-Datensatz anlegen, z. B.:
--   INSERT INTO sys_file_reference
--     (uid_local, uid_foreign, tablenames, fieldname, uid, pid, tstamp, crdate, sorting, deleted, hidden)
--   VALUES
--     (1001, <ASSET_UID>, 'tx_sailingprojects_domain_model_project', 'title_image', 1, @pid, 1735689600, 1735689600, 0, 0, 0);
--   und danach: UPDATE tx_sailingprojects_domain_model_project SET title_image = 1 WHERE uid = 1;
--   (analog fuer logo, header_image, sponsors, portrait, result_file)
-- ----------------------------------------------------------------------------
