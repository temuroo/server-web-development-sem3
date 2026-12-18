<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PagesTest extends TestCase
{
    use RefreshDatabase;
    public function test_home_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Новости');
    }

    public function test_about_page(): void
    {
        $this->get('/about')->assertOk()->assertSee('О нас');
    }

    public function test_contacts_receive_data(): void
    {
        $this->get('/contacts')
            ->assertOk()
            ->assertViewHas('contacts')
            ->assertSee('info@example.com')
            ->assertSee('251-3210');
    }
}
