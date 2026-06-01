<?php

Route::get('/debug-articles', function () {
    try {
        $articles = \App\Models\Article::all();
        
        echo "<h1>Articles Debug</h1>";
        echo "<p>Total articles: " . count($articles) . "</p>";
        
        foreach ($articles as $article) {
            echo "<h3>" . htmlspecialchars($article->title) . "</h3>";
            echo "<pre>";
            echo "ID: " . $article->id . "\n";
            echo "Featured Image (raw): " . var_export($article->featured_image, true) . "\n";
            echo "Has featured_image field: " . (isset($article->featured_image) ? 'YES' : 'NO') . "\n";
            
            if ($article->featured_image) {
                $path = 'storage/app/public/' . $article->featured_image;
                $exists = file_exists(base_path($path));
                echo "File path: " . $path . "\n";
                echo "File exists: " . ($exists ? 'YES' : 'NO') . "\n";
                echo "Asset URL: " . asset('storage/' . $article->featured_image) . "\n";
            }
            echo "</pre>";
        }
        
    } catch (Exception $e) {
        echo "<h1>Error: " . htmlspecialchars($e->getMessage()) . "</h1>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
});
