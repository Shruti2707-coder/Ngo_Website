-- ngo_schema.sql
name VARCHAR(150) NOT NULL,
email VARCHAR(255) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
role ENUM('user','admin') NOT NULL DEFAULT 'user',
phone VARCHAR(30),
address TEXT,
created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- donations
CREATE TABLE donations (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT DEFAULT NULL,
donor_name VARCHAR(150) NOT NULL,
donor_email VARCHAR(255),
amount DECIMAL(10,2) NOT NULL,
payment_status VARCHAR(50) NOT NULL DEFAULT 'completed',
txn_id VARCHAR(100),
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- events
CREATE TABLE events (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
description TEXT,
event_date DATE,
location VARCHAR(255),
image VARCHAR(255),
created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- volunteers
CREATE TABLE volunteers (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT DEFAULT NULL,
name VARCHAR(150) NOT NULL,
email VARCHAR(255) NOT NULL,
phone VARCHAR(30),
message TEXT,
status ENUM('pending','accepted','rejected') DEFAULT 'pending',
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- news
CREATE TABLE news (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
content TEXT,
image VARCHAR(255),
created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;