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
	logo int(11) unsigned DEFAULT '0' NOT NULL,
	title_image int(11) unsigned DEFAULT '0' NOT NULL,
	video_url varchar(2048) DEFAULT '' NOT NULL,
	website varchar(2048) DEFAULT '' NOT NULL,
	tracking_url varchar(2048) DEFAULT '' NOT NULL,
	home_base varchar(255) DEFAULT '' NOT NULL,
	boat_name varchar(255) DEFAULT '' NOT NULL,
	boat_description text,
	social_youtube varchar(2048) DEFAULT '' NOT NULL,
	social_facebook varchar(2048) DEFAULT '' NOT NULL,
	social_instagram varchar(2048) DEFAULT '' NOT NULL,
	social_linkedin varchar(2048) DEFAULT '' NOT NULL,
	project_leader int(11) unsigned DEFAULT '0' NOT NULL,
	members int(11) unsigned DEFAULT '0' NOT NULL,
	similar_projects int(11) unsigned DEFAULT '0' NOT NULL,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY slug (slug(191))
);

CREATE TABLE tx_sailingprojects_domain_model_member (
	uid int(11) NOT NULL auto_increment,
	pid int(11) DEFAULT '0' NOT NULL,
	tstamp int(11) DEFAULT '0' NOT NULL,
	crdate int(11) DEFAULT '0' NOT NULL,
	deleted tinyint(4) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	project int(11) unsigned DEFAULT '0' NOT NULL,
	fe_user int(11) unsigned DEFAULT '0' NOT NULL,
	start_date date DEFAULT NULL,
	end_date date DEFAULT NULL,

	PRIMARY KEY (uid),
	KEY parent (pid),
	KEY project (project),
	KEY fe_user (fe_user)
);

CREATE TABLE tx_sailingprojects_domain_model_project_similar_projects_mm (
	uid_local int(11) unsigned DEFAULT '0' NOT NULL,
	uid_foreign int(11) unsigned DEFAULT '0' NOT NULL,
	sorting int(11) unsigned DEFAULT '0' NOT NULL,

	KEY uid_local (uid_local),
	KEY uid_foreign (uid_foreign)
);
