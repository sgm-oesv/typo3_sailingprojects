CREATE TABLE tx_sailingprojects_domain_model_project (
	uid int(11) NOT NULL auto_increment,
	pid int(11) DEFAULT '0' NOT NULL,
	tstamp int(11) DEFAULT '0' NOT NULL,
	crdate int(11) DEFAULT '0' NOT NULL,
	deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
	hidden tinyint(4) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	title varchar(255) DEFAULT '' NOT NULL,
	slug varchar(2048) DEFAULT '' NOT NULL,
	short_description varchar(160) DEFAULT '' NOT NULL,
	description text,
	start_date date DEFAULT NULL,
	end_date date DEFAULT NULL,
	area tinyint(4) unsigned DEFAULT '0' NOT NULL,
	featured tinyint(4) unsigned DEFAULT '0' NOT NULL,
	max_persons int(11) DEFAULT '0' NOT NULL,
	contact text,
	submitter_note text,
	logo int(11) unsigned DEFAULT '0' NOT NULL,
	title_image int(11) unsigned DEFAULT '0' NOT NULL,
	header_image int(11) unsigned DEFAULT '0' NOT NULL,
	sponsors int(11) unsigned DEFAULT '0' NOT NULL,
	gallery int(11) unsigned DEFAULT '0' NOT NULL,
	video_url text,
	website text,
	tracking_url text,
	home_base varchar(255) DEFAULT '' NOT NULL,
	boat_name varchar(255) DEFAULT '' NOT NULL,
	boat_type varchar(255) DEFAULT '' NOT NULL,
	boat_description text,
	boat_gallery int(11) unsigned DEFAULT '0' NOT NULL,
	social_youtube text,
	social_facebook text,
	social_instagram text,
	social_linkedin text,
	leaders int(11) unsigned DEFAULT '0' NOT NULL,
	members int(11) unsigned DEFAULT '0' NOT NULL,
	results int(11) unsigned DEFAULT '0' NOT NULL,
	similar_projects int(11) unsigned DEFAULT '0' NOT NULL,
	categories int(11) unsigned DEFAULT '0' NOT NULL,
	frontend_user int(11) unsigned DEFAULT '0' NOT NULL,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY slug (slug(191)),
	KEY frontend_user (frontend_user)
);

# Person (Teammember) – ohne Projektbezug, reiner Personendatensatz
CREATE TABLE tx_sailingprojects_domain_model_member (
	uid int(11) NOT NULL auto_increment,
	pid int(11) DEFAULT '0' NOT NULL,
	tstamp int(11) DEFAULT '0' NOT NULL,
	crdate int(11) DEFAULT '0' NOT NULL,
	deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	first_name varchar(255) DEFAULT '' NOT NULL,
	last_name varchar(255) DEFAULT '' NOT NULL,
	oesv_id varchar(255) DEFAULT '' NOT NULL,
	world_sailing_id varchar(255) DEFAULT '' NOT NULL,
	social_youtube text,
	social_facebook text,
	social_instagram text,
	social_linkedin text,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY oesv_id (oesv_id(191)),
	KEY world_sailing_id (world_sailing_id(191))
);

# Relationsdatensatz: verbindet Projekt + Project Member mit Zusatzdaten
CREATE TABLE tx_sailingprojects_domain_model_membership (
	uid int(11) NOT NULL auto_increment,
	pid int(11) DEFAULT '0' NOT NULL,
	tstamp int(11) DEFAULT '0' NOT NULL,
	crdate int(11) DEFAULT '0' NOT NULL,
	deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	project int(11) unsigned DEFAULT '0' NOT NULL,
	member int(11) unsigned DEFAULT '0' NOT NULL,
	nickname varchar(255) DEFAULT '' NOT NULL,
	portrait int(11) unsigned DEFAULT '0' NOT NULL,
	start_date date DEFAULT NULL,
	end_date date DEFAULT NULL,
	tasks text,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY project (project),
	KEY member (member)
);

# Regattaergebnis eines Projekts
CREATE TABLE tx_sailingprojects_domain_model_result (
	uid int(11) NOT NULL auto_increment,
	pid int(11) DEFAULT '0' NOT NULL,
	tstamp int(11) DEFAULT '0' NOT NULL,
	crdate int(11) DEFAULT '0' NOT NULL,
	deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	project int(11) unsigned DEFAULT '0' NOT NULL,
	event_title varchar(255) DEFAULT '' NOT NULL,
	country varchar(3) DEFAULT '' NOT NULL,
	start_date date DEFAULT NULL,
	end_date date DEFAULT NULL,
	placing varchar(50) DEFAULT '' NOT NULL,
	participants int(11) unsigned DEFAULT '0' NOT NULL,
	result_url text,
	regatta_url text,
	result_file int(11) unsigned DEFAULT '0' NOT NULL,
	report text,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY project (project)
);

CREATE TABLE tx_sailingprojects_domain_model_project_category_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	tablenames varchar(255) DEFAULT '' NOT NULL,
	fieldname varchar(255) DEFAULT '' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);

CREATE TABLE tx_sailingprojects_domain_model_project_leaders_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);

CREATE TABLE tx_sailingprojects_domain_model_project_similar_projects_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);
