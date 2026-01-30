-- =========================================
-- USERS
-- =========================================
CREATE TABLE users (
  user_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(128) NOT NULL,
  email VARCHAR(128) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id),
  UNIQUE KEY idx_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- PROFILE
-- =========================================
CREATE TABLE profile (
  profile_id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  first_name VARCHAR(128),
  last_name VARCHAR(128),
  headline VARCHAR(255),
  summary TEXT,
  PRIMARY KEY (profile_id),
  KEY idx_profile_user (user_id),
  CONSTRAINT fk_profile_user
    FOREIGN KEY (user_id)
    REFERENCES users (user_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- POSITION
-- =========================================
CREATE TABLE position (
  position_id INT NOT NULL AUTO_INCREMENT,
  profile_id INT NOT NULL,
  sort_order INT,
  start_year INT,
  description TEXT,
  PRIMARY KEY (position_id),
  KEY idx_position_profile (profile_id),
  CONSTRAINT fk_position_profile
    FOREIGN KEY (profile_id)
    REFERENCES profile (profile_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- INSTITUTION
-- =========================================
CREATE TABLE institution (
  institution_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  PRIMARY KEY (institution_id),
  UNIQUE KEY idx_institution_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- EDUCATION
-- =========================================
CREATE TABLE education (
  profile_id INT NOT NULL,
  institution_id INT NOT NULL,
  sort_order INT,
  start_year INT,
  PRIMARY KEY (profile_id, institution_id),
  KEY idx_education_profile (profile_id),
  KEY idx_education_institution (institution_id),
  CONSTRAINT fk_education_profile
    FOREIGN KEY (profile_id)
    REFERENCES profile (profile_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_education_institution
    FOREIGN KEY (institution_id)
    REFERENCES institution (institution_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- SEED DATA FOR INSTITUTIONS
-- =========================================
INSERT INTO institution (name) VALUES
 ('University of Michigan'),
 ('University of Virginia'),
 ('University of Oxford'),
 ('University of Cambridge'),
 ('Stanford University'),
 ('Duke University'),
 ('Michigan State University'),
 ('Mississippi State University'),
 ('Montana State University');
