CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20),
    category_id INT NULL,
    year_published SMALLINT,
    quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (name) VALUES
  ('Fiction'), ('Science'), ('Technology'), ('History');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
  ('Noli Me Tangere', 'Jose Rizal', '9789712715037', 1, 1887, 5),
  ('A Brief History of Time', 'Stephen Hawking', '9780553380163', 2, 1988, 3),
  ('Clean Code', 'Robert C. Martin', '9780132350884', 3, 2008, 4),
  ('Guns, Germs, and Steel', 'Jared Diamond', '9780393317558', 4, 1997, 2);