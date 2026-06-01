<?php
// File test untuk debug featured_image
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\Article;

// Get all articles
$articles = Article::all();

echo "=== ARTICLES IN DATABASE ===\n";
foreach ($articles as $article) {
    echo "ID: {$article->id}\n";
    echo "Title: {$article->title}\n";
    echo "Featured Image: " . ($article->featured_image ? $article->featured_image : 'NULL') . "\n";
    
    if ($article->featured_image) {
        $path = 'storage/app/public/' . $article->featured_image;
        $exists = file_exists($path);
        echo "File Exists: " . ($exists ? 'YES' : 'NO') . "\n";
    }
    echo "---\n";
}
