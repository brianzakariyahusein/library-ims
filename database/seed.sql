INSERT IGNORE INTO categories (id, name) VALUES
    (1, 'Fiction'),
    (2, 'Science Fiction'),
    (3, 'Classic'),
    (4, 'Technology'),
    (5, 'History');

INSERT IGNORE INTO books (isbn, title, author, category_id, publisher, publication_year, total_copies, description) VALUES
    ('9780743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 3, 'Scribner', 1925, 4, 'A story of ambition and lost love in the Jazz Age.'),
    ('9780061120084', 'To Kill a Mockingbird', 'Harper Lee', 3, 'Harper Perennial', 1960, 5, 'A young girl witnesses racial injustice in a small Southern town.'),
    ('9780451524935', '1984', 'George Orwell', 2, 'Signet Classics', 1949, 6, 'A dystopian novel about surveillance and totalitarian power.'),
    ('9780141439518', 'Pride and Prejudice', 'Jane Austen', 3, 'Penguin Classics', 2003, 3, 'Elizabeth Bennet navigates love, class, and family expectations.'),
    ('9780261103573', 'The Fellowship of the Ring', 'J. R. R. Tolkien', 1, 'HarperCollins', 1954, 4, 'The first volume of The Lord of the Rings.'),
    ('9780132350884', 'Clean Code', 'Robert C. Martin', 4, 'Prentice Hall', 2008, 2, 'A handbook of agile software craftsmanship.'),
    ('9780201633610', 'Design Patterns', 'Erich Gamma et al.', 4, 'Addison-Wesley', 1994, 2, 'Elements of reusable object-oriented software.'),
    ('9780596007126', 'Head First Design Patterns', 'Eric Freeman et al.', 4, 'O''Reilly Media', 2004, 3, 'A brain-friendly guide to software design patterns.'),
    ('9780062316097', 'Sapiens', 'Yuval Noah Harari', 5, 'Harper', 2015, 3, 'A brief history of humankind.'),
    ('9780321356680', 'Effective Java', 'Joshua Bloch', 4, 'Addison-Wesley', 2008, 2, 'Best practices for the Java platform.');
