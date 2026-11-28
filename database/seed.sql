INSERT IGNORE INTO categories (id, name) VALUES
    (1, 'Fiction'),
    (2, 'Science Fiction'),
    (3, 'Classic'),
    (4, 'Technology'),
    (5, 'History');

INSERT IGNORE INTO shelves (id, code, name) VALUES
    (1, 'A-01', 'Fiction, ground floor'),
    (2, 'A-02', 'Classics, ground floor'),
    (3, 'B-01', 'Technology, first floor'),
    (4, 'B-02', 'History, first floor');

INSERT IGNORE INTO books (isbn, title, author, category_id, shelf_id, publisher, publication_year, total_copies, description) VALUES
    ('9780743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 3, 2, 'Scribner', 1925, 4, 'A story of ambition and lost love in the Jazz Age.'),
    ('9780061120084', 'To Kill a Mockingbird', 'Harper Lee', 3, 2, 'Harper Perennial', 1960, 5, 'A young girl witnesses racial injustice in a small Southern town.'),
    ('9780451524935', '1984', 'George Orwell', 2, 1, 'Signet Classics', 1949, 6, 'A dystopian novel about surveillance and totalitarian power.'),
    ('9780141439518', 'Pride and Prejudice', 'Jane Austen', 3, 2, 'Penguin Classics', 2003, 3, 'Elizabeth Bennet navigates love, class, and family expectations.'),
    ('9780261103573', 'The Fellowship of the Ring', 'J. R. R. Tolkien', 1, 1, 'HarperCollins', 1954, 4, 'The first volume of The Lord of the Rings.'),
    ('9780132350884', 'Clean Code', 'Robert C. Martin', 4, 3, 'Prentice Hall', 2008, 2, 'A handbook of agile software craftsmanship.'),
    ('9780201633610', 'Design Patterns', 'Erich Gamma et al.', 4, 3, 'Addison-Wesley', 1994, 2, 'Elements of reusable object-oriented software.'),
    ('9780596007126', 'Head First Design Patterns', 'Eric Freeman et al.', 4, 3, 'O''Reilly Media', 2004, 3, 'A brain-friendly guide to software design patterns.'),
    ('9780062316097', 'Sapiens', 'Yuval Noah Harari', 5, 4, 'Harper', 2015, 3, 'A brief history of humankind.'),
    ('9780321356680', 'Effective Java', 'Joshua Bloch', 4, 3, 'Addison-Wesley', 2008, 2, 'Best practices for the Java platform.');

INSERT IGNORE INTO members (id, member_code, full_name, phone, email, address, status) VALUES
    (1, 'M-0001', 'Budi Santoso', '081234567890', 'budi@example.com', 'Jl. Melati No. 1, Tangerang Selatan', 'active'),
    (2, 'M-0002', 'Siti Rahayu', '081298765432', NULL, NULL, 'active');
