-- David Gregory | CSC-356 | Ares Passage
-- Run this script once in MySQL Workbench or import it in phpMyAdmin.
-- Use a fresh database name. No existing tables are dropped.
CREATE DATABASE IF NOT EXISTS ares_passage CHARACTER SET utf8mb4;
USE ares_passage;

-- Passenger capacity excludes the flight crew.
CREATE TABLE Spacecraft (
    spacecraft_id INT PRIMARY KEY AUTO_INCREMENT,
    craft_name VARCHAR(50) NOT NULL UNIQUE,
    model VARCHAR(40) NOT NULL,
    passenger_capacity SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

-- The example.com addresses belong to fictional crew members.
CREATE TABLE Employees (
    employee_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(40) NOT NULL,
    last_name VARCHAR(40) NOT NULL,
    job_title VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Each terminal has a short code for departure boards.
CREATE TABLE Spaceports (
    spaceport_id INT PRIMARY KEY AUTO_INCREMENT,
    port_name VARCHAR(60) NOT NULL,
    port_code CHAR(3) NOT NULL UNIQUE,
    location VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

-- Each tour references one spacecraft and its departure terminal.
-- All departures follow the website's alternate Friday schedule in UTC.
CREATE TABLE Tours (
    tour_id INT PRIMARY KEY AUTO_INCREMENT,
    tour_name VARCHAR(70) NOT NULL,
    departure_utc DATETIME NOT NULL,
    spacecraft_id INT NOT NULL,
    spaceport_id INT NOT NULL,
    FOREIGN KEY (spacecraft_id) REFERENCES Spacecraft(spacecraft_id),
    FOREIGN KEY (spaceport_id) REFERENCES Spaceports(spaceport_id)
) ENGINE=InnoDB;

-- Explicit IDs make it easy to match the sample tours to their ships and ports.
START TRANSACTION;
INSERT INTO Spacecraft (spacecraft_id, craft_name, model, passenger_capacity) VALUES
(1, 'Horizon', 'Voyager V2', 24),
(2, 'Red Falcon', 'Swift S1', 12),
(3, 'Stargazer', 'Vista X3', 32),
(4, 'Odyssey', 'Voyager V2', 24),
(5, 'Solstice', 'Vista X4', 40);

INSERT INTO Employees (employee_id, first_name, last_name, job_title, email) VALUES
(1, 'Maya', 'Chen', 'Pilot', 'maya.chen@example.com'),
(2, 'Isaiah', 'Reed', 'Flight Engineer', 'isaiah.reed@example.com'),
(3, 'Elena', 'Cruz', 'Tour Guide', 'elena.cruz@example.com'),
(4, 'Noah', 'Patel', 'Mission Director', 'noah.patel@example.com'),
(5, 'Ava', 'Brooks', 'Pilot', 'ava.brooks@example.com');

INSERT INTO Spaceports (spaceport_id, port_name, port_code, location) VALUES
(1, 'Pacific Gateway', 'PGW', 'Los Angeles, California'),
(2, 'Atlantic Terminal', 'ATL', 'Cape Canaveral, Florida'),
(3, 'Desert Launch Center', 'DLC', 'Las Cruces, New Mexico'),
(4, 'Gulf Starport', 'GSP', 'Brownsville, Texas'),
(5, 'Aurora Station', 'AUR', 'Kodiak, Alaska');

INSERT INTO Tours (tour_id, tour_name, departure_utc, spacecraft_id, spaceport_id) VALUES
(1, 'Valles Marineris Flyover', '2027-01-01 18:00:00', 3, 1),
(2, 'Olympus Mons Summit View', '2027-01-15 18:00:00', 2, 4),
(3, 'Gale Crater Expedition', '2027-01-29 18:00:00', 5, 2),
(4, 'Phobos Moon Pass', '2027-02-12 18:00:00', 1, 5),
(5, 'Martian Polar Ice Tour', '2027-02-26 18:00:00', 4, 3);
COMMIT;

-- Verify the four tables. Each result should contain five rows.
SELECT * FROM Spacecraft;
SELECT * FROM Employees;
SELECT * FROM Spaceports;
SELECT * FROM Tours;
