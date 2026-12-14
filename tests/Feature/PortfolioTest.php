<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_the_home_page_renders_the_portfolio(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('profile.name', 'Hamza Awan')
                ->has('client_projects', 2)
                ->has('private_projects', 2)
                ->missing('private_projects.0.live'));
    }

    public function test_a_valid_message_is_stored(): void
    {
        $this->post('/contact', ['name' => 'Ali Khan', 'email' => 'ali@example.com', 'message' => 'I would like a Laravel website.'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas(ContactMessage::class, ['email' => 'ali@example.com']);
    }

    public function test_invalid_input_is_refused(): void
    {
        $this->post('/contact', ['name' => 'Ali123', 'email' => 'not-an-email', 'message' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }

    public function test_bots_filling_the_honeypot_are_refused(): void
    {
        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy cheap things now', 'website' => 'spam.example'])
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }
}
