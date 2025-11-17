<?php
// Создаем базу данных в папке db
$data_file = __DIR__ . '/library_data.json';

$library_data = [
    'publishers' => [
        ['publisher_id' => 1, 'name' => 'Издательство АСТ', 'city' => 'Москва'],
        ['publisher_id' => 2, 'name' => 'Питер', 'city' => 'Санкт-Петербург'],
        ['publisher_id' => 3, 'name' => 'Эксмо', 'city' => 'Москва']
    ],
    'books' => [
        ['book_id' => 'BK001', 'title' => 'PHP для начинающих', 'main_author' => 'Иван Иванов', 'publication_year' => 2020, 'price' => 1500.00, 'copies_available' => 5, 'publisher_id' => 1],
        ['book_id' => 'BK002', 'title' => 'MySQL и базы данных', 'main_author' => 'Петр Петров', 'publication_year' => 2019, 'price' => 1800.00, 'copies_available' => 3, 'publisher_id' => 2],
        ['book_id' => 'BK003', 'title' => 'JavaScript и фронтенд', 'main_author' => 'Сергей Сергеев', 'publication_year' => 2021, 'price' => 2000.00, 'copies_available' => 7, 'publisher_id' => 3]
    ],
    'readers' => [
        ['reader_id' => 1, 'full_name' => 'Алексей Алексеев', 'address' => 'ул. Ленина, д. 10', 'phone' => '+7-900-123-45-67'],
        ['reader_id' => 2, 'full_name' => 'Мария Мариева', 'address' => 'ул. Пушкина, д. 5', 'phone' => '+7-900-765-43-21']
    ],
    'issues' => [
        ['issue_id' => 1, 'reader_id' => 1, 'book_id' => 'BK001', 'issue_date' => '2024-01-15', 'return_date' => '2024-02-01', 'signature' => 'Алексеев А.А.'],
        ['issue_id' => 2, 'reader_id' => 1, 'book_id' => 'BK002', 'issue_date' => '2024-01-20', 'return_date' => null, 'signature' => 'Алексеев А.А.'],
        ['issue_id' => 3, 'reader_id' => 2, 'book_id' => 'BK003', 'issue_date' => '2024-01-25', 'return_date' => '2024-02-10', 'signature' => 'Мариева М.М.']
    ]
];

$result = file_put_contents($data_file, json_encode($library_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

if ($result !== false) {
    echo "Данные библиотеки созданы успешно в файле: $data_file\n";
    echo "Размер файла: " . $result . " байт\n";
    
    // Проверим, что файл читается
    if (file_exists($data_file)) {
        $test_data = json_decode(file_get_contents($data_file), true);
        if ($test_data) {
            echo "Файл успешно прочитан и содержит:\n";
            echo "- Издательств: " . count($test_data['publishers']) . "\n";
            echo "- Книг: " . count($test_data['books']) . "\n";
            echo "- Читателей: " . count($test_data['readers']) . "\n";
            echo "- Выдач: " . count($test_data['issues']) . "\n";
        }
    }
} else {
    echo "Ошибка создания файла!\n";
    echo "Пытался создать файл по пути: $data_file\n";
}
?>