-- ============================================================================
-- sailingprojects: Demo-Seed mit 15 Projekten (FIKTIV!)
-- Projekte in PID 9, Personen in PID 10, FAL-Dateien: sys_file UID 1-10.
-- sys_file_reference-UIDs ab 9001 (ggf. anpassen, falls schon vergeben).
-- Import: mysql -u USER -p DATENBANK < demo-seed.sql
-- ============================================================================

-- ----------------------------------------------------------------------------
-- Projekte
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_project
 (uid, pid, tstamp, crdate, deleted, hidden, sorting, title, slug, short_description, description,
  start_date, end_date, area, featured, max_persons, contact, boat_name, boat_description,
  website, video_url, tracking_url, home_base, social_youtube, social_facebook, social_instagram, social_linkedin,
  logo, title_image, header_image, sponsors, leaders, members, results, similar_projects, categories)
VALUES
(1, 9, 1735689600, 1735689600, 0, 0, 1, 'Neusiedler See Rundfahrt', 'neusiedler-see-rundfahrt', 'Klassische Rundfahrt auf dem Steppensee.', '<p>Jedes Jahr im Fruehjahr.</p>', '1998-06-06', '1998-06-07', 0, 0, 6, 'Regattabureau, Seeplatz 1, 7141 Podersdorf', 'GER 1234', '<p>Folkeboot 8m</p>', 'https://www.oesv.at', 'https://www.youtube.com/results?search_query=neusiedler+see+regatta', '', 'Podersdorf', '', '', '', '', 1, 2, 0, 2, 0, 0, 0, 0, 0),
(2, 9, 1735689600, 1735689600, 0, 0, 2, 'Wolfgangsee Challenge', 'wolfgangsee-challenge', 'Berg- und Talfahrt am Wolfgangsee.', '<p>Wechselnde Winde.</p>', '2003-05-17', '2003-05-18', 0, 0, 4, '', 'AUT 5566', '<p>J/70</p>', '', '', '', 'St. Wolfgang', '', '', '', '', 5, 6, 0, 0, 0, 0, 0, 0, 0),
(3, 9, 1735689600, 1735689600, 0, 0, 3, 'Attersee Sprint Cup', 'attersee-sprint-cup', 'Sprintwertung Attersee.', '<p>Kurze Bahnen.</p>', '2007-09-01', '2007-09-02', 0, 0, 4, '', 'AUT 7788', '', '', '', '', 'Attersee', '', '', '', '', 0, 7, 0, 0, 0, 0, 0, 0, 0),
(4, 9, 1735689600, 1735689600, 0, 0, 4, 'Adria Trophy Kroatien', 'adria-trophy-kroatien', 'Offshore-Regatta kroatische Kueste.', '<p>120 sm.</p>', '2010-06-12', '2010-06-19', 1, 0, 6, 'regatta@example.org', 'CRO 2210', '<p>Oceanis 40</p>', '', 'https://www.youtube.com/results?search_query=adria+trophy', '', 'Rovinj', '', '', '', '', 8, 9, 10, 2, 0, 0, 0, 0, 0),
(5, 9, 1735689600, 1735689600, 0, 0, 5, 'Kroatien-Toern Hvar', 'kroatien-toern-hvar', 'Inselhopping Kroatien.', '<p>Eine Woche Inselwelt.</p>', '2013-07-06', '2013-07-13', 1, 0, 8, '', 'AUT 3312', '', 'https://www.example.org/toern', '', '', 'Split', '', '', '', '', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(6, 9, 1735689600, 1735689600, 0, 0, 6, 'Atlantikueberquerung ARC', 'atlantikueberquerung-arc', 'Transatlantik mit dem ARC.', '<p>2700 sm.</p>', '2015-11-28', '2015-12-18', 1, 1, 5, 'atlantik@example.org', 'AUT 4471', '<p>Bavaria 46</p>', 'https://www.worldcruising.com', 'https://www.youtube.com/results?search_query=atlantic+crossing+ARC', 'https://tracking.example/arc2015', 'Las Palmas', 'https://www.youtube.com', '', 'https://www.instagram.com', '', 1, 2, 3, 2, 0, 0, 0, 0, 0),
(7, 9, 1735689600, 1735689600, 0, 0, 7, 'Neusiedler See Langstrecke', 'neusiedler-see-langstrecke', '24h-Regatta.', '<p>Nonstop.</p>', '2018-08-11', '2018-08-12', 0, 0, 5, '', 'AUT 5590', '', '', '', '', 'Podersdorf', '', '', '', '', 6, 7, 0, 0, 0, 0, 0, 0, 0),
(8, 9, 1735689600, 1735689600, 0, 0, 8, 'Griechenland Inselhopping', 'griechenland-inselhopping', 'Toern durch die Kykladen.', '<p>Meltemi-Segeln.</p>', '2021-06-05', '2021-06-19', 1, 0, 6, 'griechenland@example.org', 'GRE 8812', '', '', 'https://www.youtube.com/results?search_query=greek+islands+sailing', '', 'Lavrio', '', '', '', '', 8, 9, 0, 1, 0, 0, 0, 0, 0),
(9, 9, 1735689600, 1735689600, 0, 0, 9, 'Bodensee Rundfahrt', 'bodensee-rundfahrt', 'Rund um den Bodensee.', '<p>Bregenz-Romanshorn-Lindau.</p>', '2023-06-24', '2023-06-25', 0, 1, 6, '', 'AUT 9903', '<p>Dehler 38</p>', 'https://www.bregenzerfestspiele.at', '', '', 'Bregenz', '', '', '', '', 10, 1, 2, 1, 0, 0, 0, 0, 0),
(10, 9, 1735689600, 1735689600, 0, 0, 10, 'Karibik-Toern ARC 2024', 'karibik-toern-arc-2024', 'Mit dem ARC in die Karibik.', '<p>Santa Lucia.</p>', '2024-11-30', '2025-01-15', 1, 1, 4, 'karibik2024@example.org', 'AUT 1024', '<p>Lagoon 42</p>', 'https://www.worldcruising.com', 'https://www.youtube.com/results?search_query=caribbean+sailing', '', 'Mindelo', '', '', 'https://www.instagram.com', '', 3, 4, 5, 2, 0, 0, 0, 0, 0),
(11, 9, 1735689600, 1735689600, 0, 0, 11, 'Bigboat Offshore Trophy', 'bigboat-offshore-trophy', 'ORC Offshore Wertung.', '<p>Bigboat-Klasse.</p>', '2025-05-10', '2025-05-16', 1, 1, 10, 'trophy@example.org', 'AUT 2211', '<p>TP 52</p>', '', '', '', 'Biograd', '', '', '', 'https://www.linkedin.com', 5, 6, 7, 1, 0, 0, 0, 0, 0),
(12, 9, 1735689600, 1735689600, 0, 0, 12, 'Bigboat Inshore Cup', 'bigboat-inshore-cup', 'Inshore auf grossen Booten.', '<p>Kurse vor der Hafeneinfahrt.</p>', '2025-07-12', '2025-07-13', 2, 0, 8, '', 'AUT 3345', '<p>Swann 45</p>', '', '', '', 'Punat', '', '', '', '', 7, 8, 0, 0, 0, 0, 0, 0, 0),
(13, 9, 1735689600, 1735689600, 0, 0, 13, 'Shared-Boat Projekt Bodensee', 'shared-boat-bodensee', 'Gemeinsames Charterboot.', '<p>Team aus 6 Personen.</p>', '2026-04-18', '2026-04-25', 3, 0, 6, 'shared@example.org', 'AUT 4456', '', '', '', '', 'Fussach', '', '', '', '', 9, 10, 0, 1, 0, 0, 0, 0, 0),
(14, 9, 1735689600, 1735689600, 0, 0, 14, 'Jugend Toern Opti', 'jugend-toern-opti', 'Nachwuchstraining.', '<p>Opti-Klasse.</p>', '2026-06-06', '2026-06-07', 0, 0, 12, '', 'AUT 5567', '', '', '', '', 'Mattsee', '', '', '', '', 0, 0, 0, 0, 0, 0, 0, 0, 0),
(15, 9, 1735689600, 1735689600, 0, 0, 15, 'Hochsee-Meisterschaft ORC', 'hochsee-meisterschaft-orc', 'Oesterreichische Hochsee-Staatsmeisterschaft.', '<p>ORC Offshore.</p>', '2026-10-10', '2026-10-16', 1, 1, 9, 'orc@example.org', 'AUT 6678', '<p>First 35</p>', 'https://www.segelverband.at', '', 'https://tracking.example/orc2026', 'Biograd', '', '', '', '', 2, 3, 4, 2, 0, 0, 0, 0, 0);

-- ----------------------------------------------------------------------------
-- Personen (Project Member) - PID 10
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_member
 (uid, pid, tstamp, crdate, deleted, sorting, first_name, last_name, oesv_id, world_sailing_id)
VALUES
(1, 10, 1735689600, 1735689600, 0, 1, 'Anna', 'Musterfrau', 'AUT10001', 'AUTX1001A'),
(2, 10, 1735689600, 1735689600, 0, 2, 'Lukas', 'Beispiel', 'AUT10002', 'AUTX1002B'),
(3, 10, 1735689600, 1735689600, 0, 3, 'Sophie', 'Seglerin', 'AUT10003', 'AUTX1003C'),
(4, 10, 1735689600, 1735689600, 0, 4, 'Max', 'Kapitaen', 'AUT10004', 'AUTX1004D'),
(5, 10, 1735689600, 1735689600, 0, 5, 'Julia', 'Navigatorin', 'AUT10005', 'AUTX1005E'),
(6, 10, 1735689600, 1735689600, 0, 6, 'Tobias', 'Steuermann', 'AUT10006', 'AUTX1006F'),
(7, 10, 1735689600, 1735689600, 0, 7, 'Lena', 'Kochin', 'AUT10007', 'AUTX1007G'),
(8, 10, 1735689600, 1735689600, 0, 8, 'Felix', 'Vorschiff', 'AUT10008', 'AUTX1008H'),
(9, 10, 1735689600, 1735689600, 0, 9, 'Maria', 'Toernchefin', 'AUT10009', 'AUTX1009I'),
(10, 10, 1735689600, 1735689600, 0, 10, 'Jonas', 'Techniker', 'AUT10010', 'AUTX1010J'),
(11, 10, 1735689600, 1735689600, 0, 11, 'Clara', 'Social Media', 'AUT10011', 'AUTX1011K'),
(12, 10, 1735689600, 1735689600, 0, 12, 'Paul', 'Wetterfrosch', 'AUT10012', 'AUTX1012L'),
(13, 10, 1735689600, 1735689600, 0, 13, 'Nina', 'Trimmat', 'AUT10013', 'AUTX1013M'),
(14, 10, 1735689600, 1735689600, 0, 14, 'David', 'Shorecrew', 'AUT10014', 'AUTX1014N'),
(15, 10, 1735689600, 1735689600, 0, 15, 'Sarah', 'Medic', 'AUT10015', 'AUTX1015O');

-- ----------------------------------------------------------------------------
-- Memberships (Projekt + Person + Zusatzdaten, Portrait als FAL)
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_membership
 (uid, pid, tstamp, crdate, deleted, sorting, project, member, nickname, portrait, start_date, end_date, tasks)
VALUES
(1, 9, 1735689600, 1735689600, 0, 1, 1, 1, 'Cookie', 1, '1998-01-01', '1998-12-31', 'Proviant'),
(2, 9, 1735689600, 1735689600, 0, 2, 1, 4, 'Kaeptn', 2, '1998-01-01', NULL, 'Skipper'),
(3, 9, 1735689600, 1735689600, 0, 3, 1, 5, '', 0, NULL, NULL, 'Navigation'),
(4, 9, 1735689600, 1735689600, 0, 4, 2, 4, 'Kaeptn', 0, '2003-01-01', '2003-12-31', 'Skipper'),
(5, 9, 1735689600, 1735689600, 0, 5, 2, 6, 'Mr. Ruder', 3, '2003-05-01', NULL, 'Steuermann'),
(6, 9, 1735689600, 1735689600, 0, 6, 4, 2, 'Luki', 4, '2010-06-01', '2010-06-30', 'Navigator'),
(7, 9, 1735689600, 1735689600, 0, 7, 4, 4, 'Kaeptn', 0, '2010-01-01', NULL, 'Skipper'),
(8, 9, 1735689600, 1735689600, 0, 8, 6, 4, 'Kaeptn', 5, '2015-01-01', '2015-12-31', 'Skipper'),
(9, 9, 1735689600, 1735689600, 0, 9, 6, 5, 'Navi', 0, '2015-11-01', NULL, 'Navigation, Wetter'),
(10, 9, 1735689600, 1735689600, 0, 10, 6, 10, 'Diesel', 6, NULL, NULL, 'Technik'),
(11, 9, 1735689600, 1735689600, 0, 11, 6, 11, 'Clara', 0, '2015-11-01', '2015-12-31', 'Social Media'),
(12, 9, 1735689600, 1735689600, 0, 12, 8, 9, 'Toernchefin', 7, '2021-06-01', '2021-06-30', 'Skipper'),
(13, 9, 1735689600, 1735689600, 0, 13, 8, 3, 'Sailor Sophie', 0, '2021-06-05', NULL, 'Trimm'),
(14, 9, 1735689600, 1735689600, 0, 14, 10, 9, 'Chefin', 8, '2024-11-01', '2025-01-31', 'Skipper'),
(15, 9, 1735689600, 1735689600, 0, 15, 10, 8, 'Deckhand', 0, '2024-11-30', NULL, 'Leinen, Anker'),
(16, 9, 1735689600, 1735689600, 0, 16, 11, 13, 'Trimmat', 9, '2025-01-01', '2025-12-31', 'Trimm, Segel'),
(17, 9, 1735689600, 1735689600, 0, 17, 11, 12, 'Wetterfrosch', 0, '2025-05-01', '2025-05-31', 'Wetterrouting'),
(18, 9, 1735689600, 1735689600, 0, 18, 11, 4, 'Kaeptn', 10, '2025-01-01', NULL, 'Skipper'),
(19, 9, 1735689600, 1735689600, 0, 19, 13, 14, 'Shorecrew', 1, '2026-04-01', NULL, 'Logistik an Land'),
(20, 9, 1735689600, 1735689600, 0, 20, 13, 1, 'Anna', 0, '2026-04-18', '2026-04-25', 'Organisation'),
(21, 9, 1735689600, 1735689600, 0, 21, 15, 15, 'Medic', 2, '2026-10-01', NULL, 'Medical'),
(22, 9, 1735689600, 1735689600, 0, 22, 15, 4, 'Kaeptn', 0, '2026-01-01', '2026-12-31', 'Skipper'),
(23, 9, 1735689600, 1735689600, 0, 23, 12, 6, '', 3, '2025-07-12', '2025-07-13', 'Steuermann'),
(24, 9, 1735689600, 1735689600, 0, 24, 9, 1, 'Anna', 4, '2023-06-01', NULL, 'Trimm'),
(25, 9, 1735689600, 1735689600, 0, 25, 7, 5, 'Navi', 0, '2018-08-01', '2018-08-31', 'Navigation');

-- ----------------------------------------------------------------------------
-- Regattaergebnisse
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_result
 (uid, pid, tstamp, crdate, deleted, sorting, project, event_title, country, start_date, end_date,
  placing, participants, result_url, regatta_url, result_file, report)
VALUES
(1, 9, 1735689600, 1735689600, 0, 1, 1, 'Neusiedler See Rundfahrt 1998', 'AUT', '1998-06-06', '1998-06-07', '3.', 'Anna Musterfrau, Max Kapitaen', 'https://www.example.org/results/nsr1998', 'https://www.example.org/regatta/nsr1998', 5, ''),
(2, 9, 1735689600, 1735689600, 0, 2, 2, 'Wolfgangsee Challenge 2003', 'AUT', '2003-05-17', '2003-05-18', '1.', 'Max Kapitaen, Tobias Steuermann', '', 'https://www.example.org/regatta/wsc2003', 0, ''),
(3, 9, 1735689600, 1735689600, 0, 3, 4, 'Adria Trophy 2010', 'CRO', '2010-06-12', '2010-06-19', '2.', 'Lukas Beispiel, Max Kapitaen', 'https://www.example.org/results/adria2010', '', 6, ''),
(4, 9, 1735689600, 1735689600, 0, 4, 6, 'Atlantic Rally for Cruisers 2015', 'CPV', '2015-11-28', '2015-12-18', '12.', 'Max Kapitaen, Julia Navigatorin', 'https://www.example.org/results/arc2015', 'https://www.worldcruising.com', 0, ''),
(5, 9, 1735689600, 1735689600, 0, 5, 8, 'Kykladen Cup 2021', 'GRE', '2021-06-05', '2021-06-12', '1.', 'Maria Toernchefin, Sophie Seglerin', '', '', 7, ''),
(6, 9, 1735689600, 1735689600, 0, 6, 11, 'Austrian Offshore Trophy 2025', 'CRO', '2025-05-10', '2025-05-16', '4.', 'Nina Trimmat, Max Kapitaen', 'https://www.example.org/results/aot2025', 'https://www.example.org/regatta/aot2025', 8, ''),
(7, 9, 1735689600, 1735689600, 0, 7, 12, 'Bigboat Inshore Cup 2025', 'CRO', '2025-07-12', '2025-07-13', '', 'Tobias Steuermann', '', '', 0, ''),
(8, 9, 1735689600, 1735689600, 0, 8, 15, 'Hochsee-SM ORC 2026', 'CRO', '2026-10-10', '2026-10-16', '2.', 'Sarah Medic, Max Kapitaen', 'https://www.example.org/results/orc2026', '', 9, ''),
(9, 9, 1735689600, 1735689600, 0, 9, 9, 'Bodensee Rundfahrt 2023', 'AUT', '2023-06-24', '2023-06-25', '4.', 'Anna Musterfrau', '', 'https://www.example.org/regatta/bsr2023', 0, ''),
(10, 9, 1735689600, 1735689600, 0, 10, 10, 'Atlantic Rally for Cruisers 2024', 'CPV', '2024-11-30', '2024-12-20', '8.', 'Maria Toernchefin, Felix Vorschiff', 'https://www.example.org/results/arc2024', 'https://www.worldcruising.com', 10, '');

-- ----------------------------------------------------------------------------
-- FAL-Dateiverknuepfungen (sys_file_reference) -> sys_file UID 1-10
-- ----------------------------------------------------------------------------
INSERT INTO sys_file_reference
 (uid, pid, tstamp, crdate, deleted, hidden, sorting, uid_local, uid_foreign, tablenames, fieldname)
VALUES
(9001, 9, 1735689600, 1735689600, 0, 0, 0, 1, 1, 'tx_sailingprojects_domain_model_project', 'logo'),
(9002, 9, 1735689600, 1735689600, 0, 0, 0, 2, 1, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9003, 9, 1735689600, 1735689600, 0, 0, 0, 3, 1, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9004, 9, 1735689600, 1735689600, 0, 0, 0, 4, 1, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9005, 9, 1735689600, 1735689600, 0, 0, 0, 5, 2, 'tx_sailingprojects_domain_model_project', 'logo'),
(9006, 9, 1735689600, 1735689600, 0, 0, 0, 6, 2, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9007, 9, 1735689600, 1735689600, 0, 0, 0, 7, 3, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9008, 9, 1735689600, 1735689600, 0, 0, 0, 8, 4, 'tx_sailingprojects_domain_model_project', 'logo'),
(9009, 9, 1735689600, 1735689600, 0, 0, 0, 9, 4, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9010, 9, 1735689600, 1735689600, 0, 0, 0, 10, 4, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9011, 9, 1735689600, 1735689600, 0, 0, 0, 1, 4, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9012, 9, 1735689600, 1735689600, 0, 0, 0, 2, 4, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9013, 9, 1735689600, 1735689600, 0, 0, 0, 1, 6, 'tx_sailingprojects_domain_model_project', 'logo'),
(9014, 9, 1735689600, 1735689600, 0, 0, 0, 2, 6, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9015, 9, 1735689600, 1735689600, 0, 0, 0, 3, 6, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9016, 9, 1735689600, 1735689600, 0, 0, 0, 4, 6, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9017, 9, 1735689600, 1735689600, 0, 0, 0, 5, 6, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9018, 9, 1735689600, 1735689600, 0, 0, 0, 6, 7, 'tx_sailingprojects_domain_model_project', 'logo'),
(9019, 9, 1735689600, 1735689600, 0, 0, 0, 7, 7, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9020, 9, 1735689600, 1735689600, 0, 0, 0, 8, 8, 'tx_sailingprojects_domain_model_project', 'logo'),
(9021, 9, 1735689600, 1735689600, 0, 0, 0, 9, 8, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9022, 9, 1735689600, 1735689600, 0, 0, 0, 6, 8, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9023, 9, 1735689600, 1735689600, 0, 0, 0, 10, 9, 'tx_sailingprojects_domain_model_project', 'logo'),
(9024, 9, 1735689600, 1735689600, 0, 0, 0, 1, 9, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9025, 9, 1735689600, 1735689600, 0, 0, 0, 2, 9, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9026, 9, 1735689600, 1735689600, 0, 0, 0, 7, 9, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9027, 9, 1735689600, 1735689600, 0, 0, 0, 3, 10, 'tx_sailingprojects_domain_model_project', 'logo'),
(9028, 9, 1735689600, 1735689600, 0, 0, 0, 4, 10, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9029, 9, 1735689600, 1735689600, 0, 0, 0, 5, 10, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9030, 9, 1735689600, 1735689600, 0, 0, 0, 8, 10, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9031, 9, 1735689600, 1735689600, 0, 0, 0, 9, 10, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9032, 9, 1735689600, 1735689600, 0, 0, 0, 5, 11, 'tx_sailingprojects_domain_model_project', 'logo'),
(9033, 9, 1735689600, 1735689600, 0, 0, 0, 6, 11, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9034, 9, 1735689600, 1735689600, 0, 0, 0, 7, 11, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9035, 9, 1735689600, 1735689600, 0, 0, 0, 10, 11, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9036, 9, 1735689600, 1735689600, 0, 0, 0, 7, 12, 'tx_sailingprojects_domain_model_project', 'logo'),
(9037, 9, 1735689600, 1735689600, 0, 0, 0, 8, 12, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9038, 9, 1735689600, 1735689600, 0, 0, 0, 9, 13, 'tx_sailingprojects_domain_model_project', 'logo'),
(9039, 9, 1735689600, 1735689600, 0, 0, 0, 10, 13, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9040, 9, 1735689600, 1735689600, 0, 0, 0, 1, 13, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9041, 9, 1735689600, 1735689600, 0, 0, 0, 2, 15, 'tx_sailingprojects_domain_model_project', 'logo'),
(9042, 9, 1735689600, 1735689600, 0, 0, 0, 3, 15, 'tx_sailingprojects_domain_model_project', 'title_image'),
(9043, 9, 1735689600, 1735689600, 0, 0, 0, 4, 15, 'tx_sailingprojects_domain_model_project', 'header_image'),
(9044, 9, 1735689600, 1735689600, 0, 0, 0, 2, 15, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9045, 9, 1735689600, 1735689600, 0, 0, 0, 3, 15, 'tx_sailingprojects_domain_model_project', 'sponsors'),
(9046, 9, 1735689600, 1735689600, 0, 0, 0, 1, 1, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9047, 9, 1735689600, 1735689600, 0, 0, 0, 2, 2, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9048, 9, 1735689600, 1735689600, 0, 0, 0, 3, 5, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9049, 9, 1735689600, 1735689600, 0, 0, 0, 4, 6, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9050, 9, 1735689600, 1735689600, 0, 0, 0, 5, 8, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9051, 9, 1735689600, 1735689600, 0, 0, 0, 6, 10, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9052, 9, 1735689600, 1735689600, 0, 0, 0, 7, 12, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9053, 9, 1735689600, 1735689600, 0, 0, 0, 8, 14, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9054, 9, 1735689600, 1735689600, 0, 0, 0, 9, 16, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9055, 9, 1735689600, 1735689600, 0, 0, 0, 10, 18, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9056, 9, 1735689600, 1735689600, 0, 0, 0, 1, 19, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9057, 9, 1735689600, 1735689600, 0, 0, 0, 2, 21, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9058, 9, 1735689600, 1735689600, 0, 0, 0, 3, 23, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9059, 9, 1735689600, 1735689600, 0, 0, 0, 4, 24, 'tx_sailingprojects_domain_model_membership', 'portrait'),
(9060, 9, 1735689600, 1735689600, 0, 0, 0, 5, 1, 'tx_sailingprojects_domain_model_result', 'result_file'),
(9061, 9, 1735689600, 1735689600, 0, 0, 0, 6, 3, 'tx_sailingprojects_domain_model_result', 'result_file'),
(9062, 9, 1735689600, 1735689600, 0, 0, 0, 7, 5, 'tx_sailingprojects_domain_model_result', 'result_file'),
(9063, 9, 1735689600, 1735689600, 0, 0, 0, 8, 6, 'tx_sailingprojects_domain_model_result', 'result_file'),
(9064, 9, 1735689600, 1735689600, 0, 0, 0, 9, 8, 'tx_sailingprojects_domain_model_result', 'result_file'),
(9065, 9, 1735689600, 1735689600, 0, 0, 0, 10, 10, 'tx_sailingprojects_domain_model_result', 'result_file');

-- ----------------------------------------------------------------------------
-- Projektleiter (MM) und aehnliche Projekte (MM)
-- ----------------------------------------------------------------------------
INSERT INTO tx_sailingprojects_domain_model_project_leaders_mm (uid_local, uid_foreign, sorting) VALUES
(1, 4, 1),
(2, 4, 1),
(4, 2, 1),
(6, 4, 1),
(8, 9, 1),
(9, 1, 1),
(10, 9, 1),
(11, 4, 1),
(13, 1, 1),
(15, 4, 1);

INSERT INTO tx_sailingprojects_domain_model_project_similar_projects_mm (uid_local, uid_foreign, sorting) VALUES
(1, 7, 1),
(7, 1, 1),
(4, 5, 1),
(5, 4, 1),
(6, 10, 1),
(10, 6, 1),
(11, 15, 1),
(15, 11, 1),
(12, 11, 1),
(2, 3, 1),
(3, 2, 1),
(13, 9, 1),
(9, 13, 1);

-- Zaehler-Spalten aktualisieren
UPDATE tx_sailingprojects_domain_model_project p SET
  members = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_membership m WHERE m.project = p.uid AND m.deleted = 0),
  results = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_result r WHERE r.project = p.uid AND r.deleted = 0),
  leaders = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_project_leaders_mm l WHERE l.uid_local = p.uid),
  similar_projects = (SELECT COUNT(*) FROM tx_sailingprojects_domain_model_project_similar_projects_mm s WHERE s.uid_local = p.uid);

-- Demo: Projekttypen (Bereich) National Team / Youth National Team / Youth Team
UPDATE tx_sailingprojects_domain_model_project SET area = 4 WHERE uid IN (1, 2);
UPDATE tx_sailingprojects_domain_model_project SET area = 5 WHERE uid IN (3, 4, 5);
UPDATE tx_sailingprojects_domain_model_project SET area = 6 WHERE uid IN (6, 7, 8);

-- Demo: Galerie-Bilder (FAL-Referenzen fieldname 'gallery', sys_file 1-10 wiederverwendet, mit Titel/Beschreibung)
INSERT INTO sys_file_reference
 (uid, pid, tstamp, crdate, deleted, hidden, sorting, uid_local, uid_foreign, tablenames, fieldname, title, description)
VALUES
(9101, 9, 1735689600, 1735689600, 0, 0, 0, 3, 1, 'tx_sailingprojects_domain_model_project', 'gallery', 'Start bei Sonnenaufgang', 'Crew bereitet das Boot vor dem ersten Start vor.'),
(9102, 9, 1735689600, 1735689600, 0, 0, 1, 4, 1, 'tx_sailingprojects_domain_model_project', 'gallery', 'Am Wind', 'Volle Konzentration im Cockpit.'),
(9103, 9, 1735689600, 1735689600, 0, 0, 2, 5, 1, 'tx_sailingprojects_domain_model_project', 'gallery', 'Wende am Luvtonne', 'Spinnaker-Setzen an der Tonne.'),
(9104, 9, 1735689600, 1735689600, 0, 0, 0, 6, 2, 'tx_sailingprojects_domain_model_project', 'gallery', 'Nachtwache', 'Sterne über dem offenen Meer.'),
(9105, 9, 1735689600, 1735689600, 0, 0, 1, 7, 2, 'tx_sailingprojects_domain_model_project', 'gallery', 'Hafenmanöver', 'Anlegen bei Gegenwind.'),
(9106, 9, 1735689600, 1735689600, 0, 0, 0, 8, 3, 'tx_sailingprojects_domain_model_project', 'gallery', 'Jugendteam an Deck', 'Nachwuchscamps am Steg.');
UPDATE tx_sailingprojects_domain_model_project SET gallery = 3 WHERE uid = 1;
UPDATE tx_sailingprojects_domain_model_project SET gallery = 2 WHERE uid = 2;
UPDATE tx_sailingprojects_domain_model_project SET gallery = 1 WHERE uid = 3;
