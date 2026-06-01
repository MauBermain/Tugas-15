<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=tugas14', 'root', '');
    
    // Check if column exists
    $stmt = $pdo->query('DESCRIBE articles');
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('featured_image', $columns)) {
        // Add the column
        $pdo->exec('ALTER TABLE articles ADD COLUMN featured_image VARCHAR(255) NULL AFTER body');
        echo 'Column featured_image added successfully!' . PHP_EOL;
    } else {
        echo 'Column featured_image already exists!' . PHP_EOL;
    }
    
    // Show articles
    $stmt = $pdo->query('SELECT id, title, featured_image FROM articles');
    echo PHP_EOL . 'Articles:' . PHP_EOL;
    foreach($stmt->fetchAll() as $row) {
        echo 'ID: ' . $row['id'] . ' | Title: ' . $row['title'] . ' | Image: ' . ($row['featured_image'] ?: 'NULL') . PHP_EOL;
    }
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
