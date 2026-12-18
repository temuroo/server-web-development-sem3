<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArticlesTest extends TestCase
{
    public function test_articles_are_loaded_from_json(): void
    {
        $articles = json_decode(file_get_contents(public_path('articles.json')), true);
        $this->get('/json-news')
            ->assertOk()
            ->assertViewHas('articles', $articles)
            ->assertSee('What is Lorem Ipsum?')
            ->assertSee('Why do we use it?');
        $this->assertCount(6, $articles);

        foreach ($articles as $article) {
            $this->assertFileExists(public_path($article['preview_image']));
            $this->assertFileExists(public_path($article['full_image']));
        }
    }

    public function test_gallery_shows_full_image(): void
    {
        $this->get('/galery/1')->assertOk()->assertSee('full_2.jpeg');
        $this->get('/galery/2')->assertOk()->assertSee('full.webp');
        $this->get('/galery/6')->assertOk();
    }

    public function test_invalid_gallery_index_returns_404(): void
    {
        $this->get('/galery/0')->assertNotFound();
        $this->get('/galery/7')->assertNotFound();
        $this->get('/galery/abc')->assertNotFound();
    }
}
