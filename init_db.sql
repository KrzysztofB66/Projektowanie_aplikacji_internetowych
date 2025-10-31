DROP DATABASE IF EXISTS portal_gry;
CREATE DATABASE portal_gry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal_gry;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255),
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','moderator','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE games (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  genre VARCHAR(100),
  developer VARCHAR(100),
  release_date DATE,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  game_id INT NOT NULL,
  user_id INT NOT NULL,
  content TEXT NOT NULL,
  rating INT DEFAULT 0,
  status ENUM('pending','approved') DEFAULT 'approved',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  game_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);

INSERT INTO users (username, email, password_hash, role)
VALUES ('admin', 'admin@example.com', '$2y$10$DPr.OBMfEwQnRGQm2zhlNO95vh4B.mO0HojO7pTFDhOQ4fS28m8NO', 'admin'); 
-- hasło: haslo123

INSERT INTO games (title, description, genre, developer, release_date, image) VALUES
('Cyberpunk 2077', 'Futurystyczne RPG akcji w Night City.', 'RPG', 'CD Projekt Red', '2020-12-10', 'uploads/cyberpunk.jpg'),
('The Witcher 3: Wild Hunt', 'Epickie RPG fantasy.', 'RPG', 'CD Projekt Red', '2015-05-19', 'uploads/witcher3.jpg');

CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE slider (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gallery_id INT,
    position INT,
    FOREIGN KEY (gallery_id) REFERENCES gallery(id) ON DELETE CASCADE
);
