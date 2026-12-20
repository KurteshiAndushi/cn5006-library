-- =====================================================================
-- CN5006 - Dhmotikh Vivliothhkh (Meros A΄)
-- Export vashs dedomenwn gia MariaDB / MySQL (XAMPP)
--
-- H vash sxediazetai gia OLH thn efarmogh (Meros A΄ kai V΄):
--   roles               -> roloi xrhstwn (Melos / Vivliothhkonomos)
--   users               -> xrhstes ths efarmoghs
--   books               -> vivlia (kathe eggrafh = ENA antitupo)
--   reservation_states  -> lookup table me tis katastaseis krathshs
--   reservations        -> krathseis vivliwn apo melh
--   loans               -> daneismoi vivliwn
--
-- Eisagwgh: phpMyAdmin -> Import -> epilogh autou tou arxeiou -> Go
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS library_db
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE library_db;

DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS reservation_states;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

-- ---------------------------------------------------------------------
-- roles: oi duo roloi ths efarmoghs.
-- Ta id 1 kai 2 xrhsimopoiountai ston kwdika (app/roles.php).
-- ---------------------------------------------------------------------
CREATE TABLE roles (
    id INT UNSIGNED NOT NULL,
    name VARCHAR(30) NOT NULL,            -- texniko onoma: member / librarian
    label VARCHAR(70) NOT NULL,           -- onoma pou vlepei o xrhsths
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- users: kathe xrhsths exei ENAN rolo (roles 1 -> N users).
-- To password apothhkeuetai MONO ws hash (password_hash ths PHP).
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role_id),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- books: kathe grammh einai ENA fusiko antitupo.
-- Duo antitupa tou idiou titlou = duo grammes me to idio ISBN.
-- H diathesimothta DEN apothhkeuetai edw: upologizetai apo tis energes
-- krathseis kai tous energous daneismous (LEFT JOIN, vl. app/book_model.php).
-- ---------------------------------------------------------------------
CREATE TABLE books (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) DEFAULT NULL,
    publisher VARCHAR(150) DEFAULT NULL,
    publication_year SMALLINT UNSIGNED DEFAULT NULL,
    category VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_books_title (title),
    KEY idx_books_isbn (isbn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- reservation_states: lookup table (opws to ticket_states tou Helpdesk).
-- Kathe krathsh krata mono ton kwdiko (state_code).
-- ---------------------------------------------------------------------
CREATE TABLE reservation_states (
    code VARCHAR(12) NOT NULL,
    label VARCHAR(70) NOT NULL,
    description VARCHAR(255) NOT NULL,
    PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- reservations: ena melos kanei krathsh se ena antitupo.
--   users 1 -> N reservations, books 1 -> N reservations
--   reservation_states 1 -> N reservations
-- Energh krathsh = state_code 'active'.
-- ---------------------------------------------------------------------
CREATE TABLE reservations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    state_code VARCHAR(12) NOT NULL DEFAULT 'active',
    reserved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_reservations_user (user_id),
    KEY idx_reservations_book (book_id),
    KEY idx_reservations_state (state_code),
    CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_state FOREIGN KEY (state_code) REFERENCES reservation_states (code)
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- loans: daneismos enos antitupou se ena melos.
--   users 1 -> N loans (ws daneizomenos: user_id)
--   users 1 -> N loans (ws vivliothhkonomos pou ton kataxwrhse: librarian_id)
--   books 1 -> N loans
--   reservations 1 -> 0..1 loans (an o daneismos prohlthe apo krathsh)
-- Energos daneismos = returned_at IS NULL.
-- ---------------------------------------------------------------------
CREATE TABLE loans (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    librarian_id BIGINT UNSIGNED DEFAULT NULL,
    reservation_id BIGINT UNSIGNED DEFAULT NULL,
    loaned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_at DATETIME NOT NULL,
    returned_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_loans_reservation (reservation_id),
    KEY idx_loans_user (user_id),
    KEY idx_loans_book (book_id),
    KEY idx_loans_librarian (librarian_id),
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_librarian FOREIGN KEY (librarian_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_loans_reservation FOREIGN KEY (reservation_id) REFERENCES reservations (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- Arxika dedomena
-- =====================================================================

INSERT INTO roles (id, name, label) VALUES
(1, 'member', 'Μέλος'),
(2, 'librarian', 'Βιβλιοθηκονόμος');

INSERT INTO reservation_states (code, label, description) VALUES
('active', 'Ενεργή', 'Η κράτηση ισχύει και το αντίτυπο δεν είναι διαθέσιμο για άλλη κράτηση.'),
('completed', 'Ολοκληρωμένη', 'Το μέλος παρέλαβε το βιβλίο και η κράτηση έγινε δανεισμός.'),
('cancelled', 'Ακυρωμένη', 'Η κράτηση ακυρώθηκε από το μέλος ή τον βιβλιοθηκονόμο.'),
('expired', 'Ληγμένη', 'Το μέλος δεν παρέλαβε το βιβλίο εγκαίρως.');

-- Dokimastikoi logariasmoi (oi kwdikoi einai apothhkeumenoi ws hash):
--   member@library.gr     / MemberPass2026
--   librarian@library.gr  / LibrarianPass2026
INSERT INTO users (id, username, email, password_hash, role_id) VALUES
(1, 'andi_member', 'member@library.gr', '$2y$10$CXFMcFMgbJMAEcrftubMeOqTxjNy9SeYK1nUu5BA.ilV6FhDibi6m', 1),
(2, 'andi_librarian', 'librarian@library.gr', '$2y$10$0C2i3cGS8ilztfFxYXjS8eSgauTEqIybotl4RcjR9nuq.1JSk.fTy', 2);

-- Deigma katalogou (kathe grammh = ena antitupo). Ta vivlia 1 kai 2 einai
-- duo antitupa tou idiou titlou.
INSERT INTO books (id, title, author, isbn, publisher, publication_year, category) VALUES
(1, 'Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', '9789600317350', 'Πατάκης', 2015, 'Λογοτεχνία'),
(2, 'Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', '9789600317350', 'Πατάκης', 2015, 'Λογοτεχνία'),
(3, 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', '9789607948589', 'Καζαντζάκη', 2018, 'Λογοτεχνία'),
(4, 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', '9789600311136', 'Εστία', 2010, 'Λογοτεχνία'),
(5, 'Το Καπλάνι της Βιτρίνας', 'Άλκη Ζέη', '9789601642109', 'Μεταίχμιο', 2012, 'Παιδικά'),
(6, '1984', 'George Orwell', '9789604535040', 'Κάκτος', 2019, 'Λογοτεχνία'),
(7, 'Clean Code', 'Robert C. Martin', '9780132350884', 'Prentice Hall', 2008, 'Πληροφορική'),
(8, 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', '9781098152352', 'O''Reilly', 2025, 'Πληροφορική'),
(9, 'Ιστορία της Νεότερης Ελλάδας', 'Θάνος Βερέμης', '9789600508734', 'Εστία', 2016, 'Ιστορία'),
(10, 'Ο Χάρι Πότερ και η Φιλοσοφική Λίθος', 'J. K. Rowling', '9789602742174', 'Ψυχογιός', 2016, 'Παιδικά');

-- Mia energh krathsh (vivlio 3) kai enas energos daneismos (vivlio 7),
-- wste na fainetai oti auta ta duo antitupa den einai diathesima.
INSERT INTO reservations (id, user_id, book_id, state_code, expires_at) VALUES
(1, 1, 3, 'active', DATE_ADD(NOW(), INTERVAL 3 DAY));

INSERT INTO loans (id, user_id, book_id, librarian_id, reservation_id, due_at, returned_at) VALUES
(1, 1, 7, 2, NULL, DATE_ADD(NOW(), INTERVAL 14 DAY), NULL);

ALTER TABLE users AUTO_INCREMENT = 3;
ALTER TABLE books AUTO_INCREMENT = 11;
ALTER TABLE reservations AUTO_INCREMENT = 2;
ALTER TABLE loans AUTO_INCREMENT = 2;
