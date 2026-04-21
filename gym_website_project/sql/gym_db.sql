CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('user1', '12345');

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_user VARCHAR(100) NOT NULL UNIQUE,
    admin_pass VARCHAR(255) NOT NULL
);

INSERT INTO admin (admin_user, admin_pass)
VALUES ('admin', 'admin123');

CREATE TABLE sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) NOT NULL
);

INSERT INTO sections (section_name, image_url) VALUES
('Cardio Training', 'images/cardio.jpg'),
('Weight Lifting', 'images/weights.jpg'),
('Zumba Dance', 'images/zumba.gif'),
('Yoga Sessions', 'images/yoga.gif'),
('CrossFit', 'images/gym1.jpg');

CREATE TABLE timeslots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_id INT NOT NULL,
    slot_time VARCHAR(50) NOT NULL
);

INSERT INTO timeslots (section_id, slot_time) VALUES
(1,'Morning'),
(1,'Evening'),
(2,'Morning'),
(3,'Evening'),
(4,'Night'),
(5,'Morning');

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    section_id INT NOT NULL,
    slot_time VARCHAR(50) NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO bookings (user_id, section_id, slot_time)
VALUES (1,3,'Evening');