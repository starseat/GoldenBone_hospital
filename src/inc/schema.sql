-- 황금본정형외과 홈페이지 (MySQL · MariaDB 10.x 공용, UTF-8)
CREATE TABLE IF NOT EXISTS admins (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  fail_count    INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until  DATETIME     NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title      VARCHAR(200) NOT NULL,
  body       MEDIUMTEXT   NOT NULL,
  is_notice  TINYINT(1)   NOT NULL DEFAULT 0,
  created_at DATETIME     NOT NULL,
  updated_at DATETIME     NOT NULL,
  PRIMARY KEY (id),
  KEY idx_posts_list (is_notice, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
