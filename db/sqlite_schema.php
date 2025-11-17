<?php
// Создание базы данных SQLite
try {
    $db = new PDO('sqlite:library.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Создание таблиц
    $db->exec("
        CREATE TABLE IF NOT EXISTS publishers (
            publisher_id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            city TEXT NOT NULL
        );
        
        CREATE TABLE IF NOT EXISTS books (
            book_id TEXT PRIMARY KEY,
            title TEXT NOT NULL,
            main_author TEXT NOT NULL,
            publication_year INTEGER NOT NULL,
            price REAL NOT NULL,
            copies_available INTEGER NOT NULL,
            publisher_id INTEGER NOT NULL,
            FOREIGN KEY (publisher_id) REFERENCES publishers(publisher_id)
        );
        
        CREATE TABLE IF NOT EXISTS readers (
            reader_id INTEGER PRIMARY KEY AUTOINCREMENT,
            full_name TEXT NOT NULL,
            address TEXT NOT NULL,
            phone TEXT NOT NULL
        );
        
        CREATE TABLE IF NOT EXISTS issues (
            issue_id INTEGER PRIMARY KEY AUTOINCREMENT,
            reader_id INTEGER NOT NULL,
            book_id TEXT NOT NULL,
            issue_date TEXT NOT NULL,
            return_date TEXT,
            signature TEXT NOT NULL,
            FOREIGN KEY (reader_id) REFERENCES readers(reader_id),
            FOREIGN KEY (book_id) REFERENCES books(book_id)
        );
    ");
    
    // Заполнение тестовыми данными
    $db->exec("
        INSERT OR IGNORE INTO publishers (name, city) VALUES
        ('Издательство АСТ', 'Москва'),
        ('Питер', 'Санкт-Петербург'),
        ('Эксмо', 'Москва');
        
        INSERT OR IGNORE INTO books (book_id, title, main_author, publication_year, price, copies_available, publisher_id) VALUES
        ('BK001', 'PHP для начинающих', 'Иван Иванов', 2020, 1500.00, 5, 1),
        ('BK002', 'MySQL и базы данных', 'Петр Петров', 2019, 1800.00, 3, 2),
        ('BK003', 'JavaScript и фронтенд', 'Сергей Сергеев', 2021, 2000.00, 7, 3);
        
        INSERT OR IGNORE INTO readers (full_name, address, phone) VALUES
        ('Алексей Алексеев', 'ул. Ленина, д. 10', '+7-900-123-45-67'),
        ('Мария Мариева', 'ул. Пушкина, д. 5', '+7-900-765-43-21');
        
        INSERT OR IGNORE INTO issues (reader_id, book_id, issue_date, return_date, signature) VALUES
        (1, 'BK001', '2024-01-15', '2024-02-01', 'Алексеев А.А.'),
        (1, 'BK002', '2024-01-20', NULL, 'Алексеев А.А.'),
        (2, 'BK003', '2024-01-25', '2024-02-10', 'Мариева М.М.');
    ");
    
    echo "База данных SQLite успешно создана и заполнена!";
    
} catch(PDOException $e) {
    echo "Ошибка: " . $e->getMessage();
}
?>