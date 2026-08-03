CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_email (email)
);

CREATE TABLE flights (
  id INT AUTO_INCREMENT,
  flight_number VARCHAR(255) NOT NULL,
  departure_airport VARCHAR(255) NOT NULL,
  arrival_airport VARCHAR(255) NOT NULL,
  departure_time DATETIME NOT NULL,
  arrival_time DATETIME NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE hotels (
  id INT AUTO_INCREMENT,
  hotel_name VARCHAR(255) NOT NULL,
  location VARCHAR(255) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  rating TINYINT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  flight_id INT,
  hotel_id INT,
  booking_date DATETIME NOT NULL,
  total_cost DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (flight_id) REFERENCES flights(id),
  FOREIGN KEY (hotel_id) REFERENCES hotels(id),
  INDEX idx_user_id (user_id),
  INDEX idx_flight_id (flight_id),
  INDEX idx_hotel_id (hotel_id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin'),
('user1', 'user1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'user'),
('guest1', 'guest1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'guest');

INSERT INTO flights (flight_number, departure_airport, arrival_airport, departure_time, arrival_time, price) VALUES
('FL001', 'JFK', 'LAX', '2024-01-01 08:00:00', '2024-01-01 11:00:00', 200.00),
('FL002', 'LAX', 'JFK', '2024-01-02 08:00:00', '2024-01-02 11:00:00', 250.00),
('FL003', 'ORD', 'DFW', '2024-01-03 08:00:00', '2024-01-03 10:00:00', 150.00);

INSERT INTO hotels (hotel_name, location, price, rating) VALUES
('Hotel1', 'New York', 100.00, 4),
('Hotel2', 'Los Angeles', 120.00, 5),
('Hotel3', 'Chicago', 80.00, 3);

INSERT INTO bookings (user_id, flight_id, hotel_id, booking_date, total_cost) VALUES
(1, 1, 1, '2024-01-01 07:00:00', 300.00),
(2, 2, 2, '2024-01-02 07:00:00', 370.00),
(3, 3, 3, '2024-01-03 07:00:00', 230.00);