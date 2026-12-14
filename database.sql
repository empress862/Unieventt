CREATE DATABASE IF NOT EXISTS university_events;

USE university_events;

CREATE TABLE IF NOT EXISTS registrations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(100),
    registration_number VARCHAR(30),
    email VARCHAR(100),
    course VARCHAR(100),
    year_of_study INT(11),
    event_category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_registration_number (registration_number)
);