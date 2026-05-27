-- ============================================
-- Toy Story Fan Site Database Structure
-- Based on HTML content analysis
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS toystory_db;
USE toystory_db;

-- ============================================
-- Table for Admin Users (for login system)
-- ============================================
CREATE TABLE IF NOT EXISTS tblusers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- Table for Movies (CRUD Required)
-- ============================================
CREATE TABLE IF NOT EXISTS tblmovies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    tagline VARCHAR(255),
    year INT NOT NULL,
    duration VARCHAR(20),
    rating DECIMAL(3,1),
    image_path VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- Table for Characters (CRUD Required)
-- ============================================
CREATE TABLE IF NOT EXISTS tblcharacters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100),
    quote TEXT,
    description TEXT,
    image_path VARCHAR(255),
    card_class VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- Insert Default Admin User
-- Password: admin123 (hashed with SHA256)
-- ============================================
INSERT INTO tblusers (username, password, email) VALUES 
('admin', SHA2('admin123', 256), 'admin@toystory.com');

-- ============================================
-- Insert Movies Data from HTML Content
-- ============================================
INSERT INTO tblmovies (title, tagline, year, duration, rating, image_path, description) VALUES
('Toy Story', 'Hang on for the comedy that goes to infinity and beyond!', 1995, '81 min', 8.3, 'img/toystory1.webp', 'The original classic that started it all. A cowboy doll named Woody feels threatened when a new space ranger action figure named Buzz Lightyear arrives.'),
('Toy Story 2', 'The toys are back!', 1999, '92 min', 7.9, 'img/Toy_Story_2_-_Poster.webp', 'When Woody is stolen by a toy collector, Buzz and his friends set out on a rescue mission to bring him home before Andy returns from camp.'),
('Toy Story 3', 'No toy gets left behind.', 2010, '103 min', 8.3, 'img/toystory3.jpg', 'As Andy prepares to leave for college, the toys find themselves at a daycare center where they must escape from an evil bear named Lotso.'),
('Toy Story 4', 'Get Ready to Hit the Road', 2019, '100 min', 7.7, 'img/toystory4.jpg', 'Woody and the gang embark on a road trip adventure with Bonnie''s new toy Forky, while reuniting with Bo Peep.');

-- ============================================
-- Insert Characters Data from HTML Content
-- ============================================
INSERT INTO tblcharacters (name, role, quote, description, image_path, card_class) VALUES
('Woody', 'The Cowboy Leader', 'You\'ve got a friend in me!', 'A brave and loyal pull-string cowboy doll who serves as the leader of Andy\'s toys, always putting his friends first.', 'img/woody.jpg', 'woody'),
('Buzz Lightyear', 'Space Ranger', 'To infinity and beyond!', 'A confident space ranger action figure who learns the true meaning of friendship and bravery alongside Woody.', 'img/buzz.jpg', 'buzz'),
('Jessie', 'The Yodeling Cowgirl', 'I\'m going!, I\'m going!', 'An energetic and fun-loving yodeling cowgirl who brings excitement and enthusiasm to every adventure.', 'img/jessie.jpg', 'jessie'),
('Rex', 'The Anxious Dinosaur', 'I don\'t think I can do this!', 'A caring but nervous plastic tyrannosaurus who worries about fitting in, yet always shows up for his friends.', 'img/rex.jpg', 'rexy'),
('Hamm', 'The Wise Piggy Bank', 'It\'s déjà vu all over again!', 'A smart and witty piggy bank who offers clever advice and comic relief with his sarcastic humor.', 'img/hamm.jpg', 'ham'),
('Slinky Dog', 'The Loyal Friend', 'I gotta get me one of these!', 'A loyal and friendly dachshund toy with a stretchy spring body, always ready to help his friends.', 'img/dog.jpg', 'slinky');
