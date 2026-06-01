<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Berita', 'slug' => 'berita'],
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Bisnis', 'slug' => 'bisnis'],
            ['name' => 'Hiburan', 'slug' => 'hiburan'],
            ['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['slug' => $tag['slug']],
                ['name' => $tag['name']]
            );
        }
    }
}
