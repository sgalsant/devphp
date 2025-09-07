-- Init DB de ejemplo
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password_hash) VALUES
('Ada Lovelace', 'ada@example.com', SHA2('secret123', 256)),
('Alan Turing', 'alan@example.com', SHA2('secret123', 256)),
('Grace Hopper', 'grace@example.com', SHA2('secret123', 256))
ON DUPLICATE KEY UPDATE name = VALUES(name);
