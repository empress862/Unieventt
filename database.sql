-- UniEvent portal schema
-- Safe to import more than once. Existing student records are preserved.

CREATE DATABASE IF NOT EXISTS university_events
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE university_events;

CREATE TABLE IF NOT EXISTS students (
    id INT(11) NOT NULL AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    registration_number VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) DEFAULT NULL,
    course VARCHAR(100) NOT NULL,
    year_of_study INT(11) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_student_registration (registration_number),
    KEY idx_student_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Upgrade older installations without losing student profiles.
-- Profiles created before passwords were added keep a NULL hash and must set a password before signing in.
SET @password_hash_exists := (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'students'
      AND column_name = 'password_hash'
);

SET @add_password_hash := IF(
    @password_hash_exists = 0,
    'ALTER TABLE students ADD COLUMN password_hash VARCHAR(255) DEFAULT NULL AFTER email',
    'SELECT 1'
);

PREPARE add_password_hash_stmt FROM @add_password_hash;
EXECUTE add_password_hash_stmt;
DEALLOCATE PREPARE add_password_hash_stmt;

CREATE TABLE IF NOT EXISTS events (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    venue VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_event_schedule (event_date, start_time, end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS event_registrations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    student_id INT(11) NOT NULL,
    event_id INT(11) NOT NULL,
    ticket_code VARCHAR(30) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ticket_code (ticket_code),
    UNIQUE KEY uq_student_event (student_id, event_id),
    CONSTRAINT fk_registration_student FOREIGN KEY (student_id) REFERENCES students (id) ON DELETE CASCADE,
    CONSTRAINT fk_registration_event FOREIGN KEY (event_id) REFERENCES events (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Failed sign-in and password-setup attempts used for rate limiting.
CREATE TABLE IF NOT EXISTS auth_attempts (
    id INT(11) NOT NULL AUTO_INCREMENT,
    context VARCHAR(20) NOT NULL,
    registration_number VARCHAR(30) NOT NULL,
    ip_address VARBINARY(16) NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_auth_attempt_registration (context, registration_number, attempted_at),
    KEY idx_auth_attempt_ip (context, ip_address, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Five upcoming mock events for the campus portal.
-- The first two deliberately overlap so the one-event-at-a-time rule can be tested.
INSERT INTO events (id, title, category, description, venue, event_date, start_time, end_time) VALUES
(1, 'Tech Innovators Summit', 'Technology', 'A day of student-led demos, AI talks and hands-on workshops with industry mentors.', 'Main Auditorium', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '09:00:00', '12:00:00'),
(2, 'Entrepreneurship Bootcamp', 'Career', 'Turn an idea into a pitch with practical sessions on business models, funding and presentation.', 'Business School Hall', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '10:30:00', '13:30:00'),
(3, 'Campus Sports Day', 'Sports', 'Inter-faculty tournaments, relays and friendly matches. Come ready to play or cheer.', 'University Sports Grounds', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '08:00:00', '14:00:00'),
(4, 'Career & Internship Fair', 'Career', 'Meet recruiters, explore internships and get your CV reviewed by career coaches.', 'Great Hall', DATE_ADD(CURDATE(), INTERVAL 21 DAY), '10:00:00', '15:00:00'),
(5, 'Cultural Night', 'Entertainment', 'Music, dance and food from across the university community, hosted under the stars.', 'Amphitheatre', DATE_ADD(CURDATE(), INTERVAL 28 DAY), '18:00:00', '22:00:00')
ON DUPLICATE KEY UPDATE
    title = VALUES(title),
    category = VALUES(category),
    description = VALUES(description),
    venue = VALUES(venue),
    event_date = VALUES(event_date),
    start_time = VALUES(start_time),
    end_time = VALUES(end_time);

-- The previous version of the app stored students in a "registrations" table.
-- Copy those profiles across without deleting the legacy data.
SET @legacy_table_exists := (
    SELECT COUNT(*)
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name = 'registrations'
);

SET @legacy_migration := IF(
    @legacy_table_exists > 0,
    'INSERT IGNORE INTO students (student_name, registration_number, email, course, year_of_study, created_at)
     SELECT
         COALESCE(NULLIF(TRIM(student_name), ''''), ''Student''),
         TRIM(registration_number),
         TRIM(email),
         COALESCE(NULLIF(TRIM(course), ''''), ''Not specified''),
         COALESCE(year_of_study, 1),
         COALESCE(created_at, CURRENT_TIMESTAMP)
     FROM registrations
     WHERE registration_number IS NOT NULL
       AND LENGTH(TRIM(registration_number)) > 0
       AND email IS NOT NULL
       AND LENGTH(TRIM(email)) > 0',
    'SELECT 1'
);

PREPARE legacy_migration_stmt FROM @legacy_migration;
EXECUTE legacy_migration_stmt;
DEALLOCATE PREPARE legacy_migration_stmt;
