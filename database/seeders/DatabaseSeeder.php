<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        // При повторном запуске не создаём дубликаты.
        if (Article::exists()) {
            return;
        }

        $articles = json_decode(file_get_contents(public_path('articles.json')), true);

        foreach ($articles as $article) {
            Article::create([
                'name' => $article['name'],
                'date' => Carbon::createFromFormat('d.m.Y', $article['date'])->toDateString(),
                'preview_image' => $article['preview_image'],
                'full_image' => $article['full_image'],
                'shortDesc' => $article['shortDesc'] ?? Str::limit($article['desc'], 150),
                'desc' => $article['desc'],
            ]);
        }

        // Дополнительные тестовые статьи для пагинации.
        Article::factory()->count(12)->create();
        \Illuminate\Support\Facades\Cache::flush();
    }
}
