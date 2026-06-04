-- Web LMS dummy data for Laravel + MySQL/phpMyAdmin
-- Import after running: php artisan migrate:fresh
-- All demo accounts use password: password123

SET FOREIGN_KEY_CHECKS = 0;

-- Use DELETE instead of TRUNCATE because MySQL blocks TRUNCATE on tables
-- that are referenced by foreign key constraints. This is safer for phpMyAdmin import.
DELETE FROM notifications;
DELETE FROM fines;
DELETE FROM borrowing_items;
DELETE FROM borrowings;
DELETE FROM wishlists;
DELETE FROM personal_access_tokens;
DELETE FROM sessions;
DELETE FROM password_reset_tokens;
DELETE FROM books;
DELETE FROM categories;
DELETE FROM settings;
DELETE FROM users;
DELETE FROM roles;

ALTER TABLE notifications AUTO_INCREMENT = 1;
ALTER TABLE fines AUTO_INCREMENT = 1;
ALTER TABLE borrowing_items AUTO_INCREMENT = 1;
ALTER TABLE borrowings AUTO_INCREMENT = 1;
ALTER TABLE wishlists AUTO_INCREMENT = 1;
ALTER TABLE personal_access_tokens AUTO_INCREMENT = 1;
ALTER TABLE books AUTO_INCREMENT = 1;
ALTER TABLE categories AUTO_INCREMENT = 1;
ALTER TABLE settings AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE roles AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO roles (id, name, created_at, updated_at) VALUES
(1, 'staff', NOW(), NOW()),
(2, 'student', NOW(), NOW()),
(3, 'lecturer', NOW(), NOW());

INSERT INTO settings (id, `key`, `value`, created_at, updated_at) VALUES
(1, 'max_borrow_limit', '3', NOW(), NOW()),
(2, 'borrow_duration_days', '7', NOW(), NOW()),
(3, 'fine_per_day', '1000', NOW(), NOW());

INSERT INTO users (id, name, email, email_verified_at, password, role_id, remember_token, created_at, updated_at) VALUES
(1, 'Staff Admin', 'staff@staff.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 1, NULL, NOW(), NOW()),
(2, 'Ahmad', 'ahmad@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW()),
(3, 'Nadia Putri', 'nadia@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW()),
(4, 'Rafi Pratama', 'rafi@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW()),
(5, 'Salsa Amalia', 'salsa@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW()),
(6, 'Dimas Arya', 'dimas@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW()),
(7, 'Dr. Budi Santoso', 'budi@staff.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 3, NULL, NOW(), NOW()),
(8, 'Maya Lestari', 'maya@student.ac.id', NOW(), '$2y$12$KBTAXnNmY2uJz0vy7gjDjO11948i8p8Wn2JzsMF.oQyn/Z.f0ERNq', 2, NULL, NOW(), NOW());

INSERT INTO categories (id, name, created_at, updated_at) VALUES
(1, 'Programming', NOW(), NOW()),
(2, 'Database', NOW(), NOW()),
(3, 'UI/UX Design', NOW(), NOW()),
(4, 'Software Engineering', NOW(), NOW()),
(5, 'Data Science', NOW(), NOW()),
(6, 'Business & Management', NOW(), NOW()),
(7, 'Networking', NOW(), NOW()),
(8, 'Academic Writing', NOW(), NOW());

INSERT INTO books (id, title, slug, author, publisher, year, category_id, cover_image, pages, stock_total, stock_available, description, created_at, updated_at) VALUES
(1, 'Clean Code', 'clean-code', 'Robert C. Martin', 'Prentice Hall', 2008, 1, NULL, 464, 5, 3, 'A practical guide to writing readable and maintainable software code.', '2026-05-01 08:00:00', NOW()),
(2, 'Designing Data-Intensive Applications', 'designing-data-intensive-applications', 'Martin Kleppmann', 'OReilly Media', 2017, 2, NULL, 616, 3, 2, 'Core concepts for reliable and scalable data systems.', '2026-05-02 08:00:00', NOW()),
(3, 'The Pragmatic Programmer', 'the-pragmatic-programmer', 'Andrew Hunt and David Thomas', 'Addison-Wesley', 2019, 1, NULL, 352, 4, 2, 'Software craftsmanship principles for professional developers.', '2026-05-03 08:00:00', NOW()),
(4, 'Refactoring UI', 'refactoring-ui', 'Adam Wathan and Steve Schoger', 'Refactoring UI', 2018, 3, NULL, 252, 2, 0, 'A tactical guide for improving interface design decisions.', '2026-05-04 08:00:00', NOW()),
(5, 'Database System Concepts', 'database-system-concepts', 'Abraham Silberschatz', 'McGraw Hill', 2019, 2, NULL, 1376, 3, 1, 'Comprehensive academic textbook for relational databases and transactions.', '2026-05-05 08:00:00', NOW()),
(6, 'Head First Design Patterns', 'head-first-design-patterns', 'Eric Freeman and Elisabeth Robson', 'OReilly Media', 2020, 4, NULL, 694, 3, 3, 'Pattern-based object-oriented design explained visually.', '2026-05-06 08:00:00', NOW()),
(7, 'Laravel Up and Running', 'laravel-up-and-running', 'Matt Stauffer', 'OReilly Media', 2023, 1, NULL, 552, 4, 2, 'A practical Laravel guide for building modern PHP applications.', '2026-05-07 08:00:00', NOW()),
(8, 'Dont Make Me Think', 'dont-make-me-think', 'Steve Krug', 'New Riders', 2014, 3, NULL, 216, 2, 1, 'Classic usability principles for web and product design.', '2026-05-08 08:00:00', NOW()),
(9, 'Sprint', 'sprint', 'Jake Knapp', 'Simon and Schuster', 2016, 6, NULL, 288, 2, 2, 'A five-day method for testing ideas and solving product problems.', '2026-05-09 08:00:00', NOW()),
(10, 'Introduction to Algorithms', 'introduction-to-algorithms', 'Thomas H. Cormen', 'MIT Press', 2022, 1, NULL, 1312, 2, 0, 'Foundational algorithms and data structures textbook.', '2026-05-10 08:00:00', NOW()),
(11, 'Computer Networking: A Top-Down Approach', 'computer-networking-a-top-down-approach', 'James Kurose and Keith Ross', 'Pearson', 2021, 7, NULL, 864, 3, 3, 'Networking fundamentals from application layer to physical layer.', '2026-05-11 08:00:00', NOW()),
(12, 'Software Engineering at Google', 'software-engineering-at-google', 'Titus Winters', 'OReilly Media', 2020, 4, NULL, 602, 3, 2, 'Engineering practices for large-scale software development.', '2026-05-12 08:00:00', NOW()),
(13, 'Python for Data Analysis', 'python-for-data-analysis', 'Wes McKinney', 'OReilly Media', 2022, 5, NULL, 579, 2, 1, 'Data manipulation and analysis using Python and pandas.', '2026-05-13 08:00:00', NOW()),
(14, 'Storytelling with Data', 'storytelling-with-data', 'Cole Nussbaumer Knaflic', 'Wiley', 2015, 5, NULL, 288, 2, 2, 'Clear communication principles for data visualization.', '2026-05-14 08:00:00', NOW()),
(15, 'Research Methodology', 'research-methodology', 'C. R. Kothari', 'New Age International', 2004, 8, NULL, 418, 3, 3, 'Research process, sampling, data collection, and report writing.', '2026-05-15 08:00:00', NOW()),
(16, 'Academic Writing for Graduate Students', 'academic-writing-for-graduate-students', 'John M. Swales and Christine B. Feak', 'University of Michigan Press', 2012, 8, NULL, 432, 2, 2, 'Academic writing patterns and argument structure.', '2026-05-16 08:00:00', NOW()),
(17, 'Domain-Driven Design', 'domain-driven-design', 'Eric Evans', 'Addison-Wesley', 2003, 4, NULL, 560, 2, 1, 'Strategic and tactical modeling for complex software domains.', '2026-05-17 08:00:00', NOW()),
(18, 'The Design of Everyday Things', 'the-design-of-everyday-things', 'Don Norman', 'Basic Books', 2013, 3, NULL, 368, 2, 0, 'Human-centered design principles for everyday products.', '2026-05-18 08:00:00', NOW());

INSERT INTO borrowings (id, user_id, staff_id, start_date, due_date, returned_at, status, staff_note, created_at, updated_at) VALUES
(1, 2, 1, '2026-05-20', '2026-05-27', NULL, 'borrowed', NULL, '2026-05-20 09:10:00', NOW()),
(2, 3, NULL, NULL, NULL, NULL, 'requested', NULL, '2026-06-03 10:15:00', NOW()),
(3, 4, 1, '2026-05-21', '2026-05-28', NULL, 'borrowed', NULL, '2026-05-21 13:40:00', NOW()),
(4, 5, 1, '2026-05-10', '2026-05-17', '2026-05-25 15:22:00', 'returned', NULL, '2026-05-10 11:30:00', NOW()),
(5, 5, 1, NULL, NULL, NULL, 'rejected', 'Selected book is currently out of stock. Please request another title.', '2026-06-01 14:05:00', NOW()),
(6, 6, 1, NULL, NULL, NULL, 'approved', 'Approved. Please pick up the books within 3 days.', '2026-06-02 09:25:00', NOW()),
(7, 7, 1, '2026-05-29', '2026-06-05', NULL, 'borrowed', NULL, '2026-05-29 10:00:00', NOW()),
(8, 8, 1, '2026-05-02', '2026-05-09', '2026-05-09 10:30:00', 'returned', NULL, '2026-05-02 08:45:00', NOW());

INSERT INTO borrowing_items (id, borrowing_id, book_id, quantity, created_at, updated_at) VALUES
(1, 1, 1, 1, NOW(), NOW()),
(2, 1, 3, 1, NOW(), NOW()),
(3, 2, 7, 1, NOW(), NOW()),
(4, 2, 8, 1, NOW(), NOW()),
(5, 3, 4, 1, NOW(), NOW()),
(6, 3, 10, 1, NOW(), NOW()),
(7, 4, 5, 1, NOW(), NOW()),
(8, 4, 13, 1, NOW(), NOW()),
(9, 5, 18, 1, NOW(), NOW()),
(10, 6, 12, 1, NOW(), NOW()),
(11, 6, 17, 1, NOW(), NOW()),
(12, 7, 2, 1, NOW(), NOW()),
(13, 8, 1, 1, NOW(), NOW()),
(14, 8, 15, 1, NOW(), NOW());

INSERT INTO fines (id, user_id, borrowing_id, type, amount, status, description, created_at, updated_at) VALUES
(1, 5, 4, 'late', 8000, 'unpaid', 'Late 8 days. Please settle at the library counter.', '2026-05-25 15:23:00', NOW()),
(2, 4, 3, 'late', 7000, 'unpaid', 'Currently overdue. Return the books immediately to stop additional penalties.', '2026-06-04 08:00:00', NOW()),
(3, 8, 8, 'late', 0, 'paid', 'Returned on time. No penalty charged.', '2026-05-09 10:31:00', NOW());

INSERT INTO wishlists (id, user_id, book_id, created_at, updated_at) VALUES
(1, 2, 6, '2026-06-01 09:00:00', NOW()),
(2, 2, 9, '2026-06-01 09:05:00', NOW()),
(3, 2, 14, '2026-06-02 11:00:00', NOW()),
(4, 3, 1, '2026-06-01 12:00:00', NOW()),
(5, 3, 4, '2026-06-02 13:00:00', NOW()),
(6, 4, 7, '2026-06-03 08:10:00', NOW()),
(7, 5, 18, '2026-06-03 08:20:00', NOW()),
(8, 7, 16, '2026-06-03 08:30:00', NOW());

INSERT INTO notifications (id, user_id, title, message, read_at, created_at, updated_at) VALUES
(1, 2, 'Borrowing Active', 'Your borrowed books are active. Please return them before the due date.', NULL, '2026-05-20 09:15:00', NOW()),
(2, 3, 'Request Submitted', 'Your borrowing request is waiting for staff approval.', NULL, '2026-06-03 10:16:00', NOW()),
(3, 4, 'Overdue Reminder', 'Your books are overdue. Please return them and settle the fine.', NULL, '2026-06-04 08:05:00', NOW()),
(4, 5, 'Fine Issued', 'A late return fine has been added to your account.', NULL, '2026-05-25 15:24:00', NOW()),
(5, 6, 'Request Approved', 'Your request has been approved. Please pick up the books at the library counter.', NULL, '2026-06-02 09:30:00', NOW()),
(6, 8, 'Return Completed', 'Thank you for returning the books.', '2026-05-09 11:00:00', '2026-05-09 10:35:00', NOW());

-- Demo login list:
-- staff@staff.ac.id / password123
-- ahmad@student.ac.id / password123       => active borrowed books + wishlist
-- nadia@student.ac.id / password123      => requested borrowing
-- rafi@student.ac.id / password123       => overdue borrowed books + unpaid fine
-- salsa@student.ac.id / password123      => returned late + unpaid fine + rejected request
-- dimas@student.ac.id / password123      => approved borrowing waiting pickup
-- budi@staff.ac.id / password123               => lecturer with active borrowing
-- maya@student.ac.id / password123       => clean returned history
