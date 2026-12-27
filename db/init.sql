CREATE TABLE members (
	seq BIGINT NOT NULL AUTO_INCREMENT,
    user_id VARCHAR(32) NOT NULL,    
	email VARCHAR(64) NULL,
	name VARCHAR(32) NULL DEFAULT NULL,
	password VARCHAR(128) NOT NULL,
	member_type CHAR(1) NOT NULL DEFAULT 'N', /* A: Admin, N: Normal */
	created_at DATETIME NOT NULL DEFAULT now(),
	updated_at DATETIME NOT NULL DEFAULT now(),
	deleted_at DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (seq, user_id),
	UNIQUE INDEX uq_members_user_id (user_id)
) COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;

CREATE TABLE notice (
	seq BIGINT NOT NULL AUTO_INCREMENT,
    writer_seq BIGINT NOT NULL,
	title VARCHAR(64) NULL DEFAULT NULL,
    marked CHAR(1) NOT NULL DEFAULT '0',  -- 0: 일반, 1: 마킹
	created_at DATETIME NOT NULL DEFAULT now(),
	updated_at DATETIME NOT NULL DEFAULT now(),
	deleted_at DATETIME NULL DEFAULT NULL,
    content MEDIUMTEXT NOT NULL,
	PRIMARY KEY (seq)
) COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;