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


ALTER TABLE comments
  MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending';

CREATE TABLE IF NOT EXISTS moderator_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  moderator_id INT NOT NULL,
  category_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(moderator_id, category_id),
  FOREIGN KEY (moderator_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,            -- odbiorca powiadomienia
  actor_id INT NULL,               -- kto spowodował zdarzenie (może NULL)
  type VARCHAR(50) NOT NULL,       -- np. 'comment_pending','post_approved'
  object_id INT NULL,              -- np. id komentarza/postu
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX idx_comments_game_status ON comments(game_id, status);
CREATE INDEX idx_events_user_read ON events(user_id, is_read);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

ALTER TABLE games
ADD COLUMN category_id INT NULL,
ADD FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;