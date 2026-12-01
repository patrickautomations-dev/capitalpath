<?php

namespace Tests\Feature;

use App\Models\UserRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_coming_soon_message(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('We will be online soon');
    }

    public function test_public_content_pages_render(): void
    {
        foreach ([
            '/about' => 'About',
            '/blogs' => 'Blog',
            '/investment/plan' => 'Investment Plans',
        ] as $uri => $heading) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_investment_plan_page_does_not_render_public_navbars(): void
    {
        $this->get(route('investment.plan'))
            ->assertOk()
            ->assertSee('Choose a plan that fits your goals')
            ->assertDontSee('All Right Reserved');
    }

    public function test_investment_plan_page_shows_one_thousand_minimum(): void
    {
        $this->get(route('investment.plan'))
            ->assertOk()
            ->assertSee('Minimum investment is $1,000')
            ->assertSee('$1,000');
    }

    public function test_investment_plan_page_shows_requested_plans_and_buttons(): void
    {
        $this->get(route('investment.plan'))
            ->assertOk()
            ->assertSee('BEGINNER PLAN')
            ->assertSee('PLATINUM PLAN')
            ->assertSee('PREMIUM PLAN')
            ->assertSee('STANDARD PLAN 14X LEVERAGE')
            ->assertSee('STARTER PLAN 12X LEVERAGE')
            ->assertSee('TOP PERFOMER')
            ->assertSee('RECOMMENDED')
            ->assertSee('$300,000.00')
            ->assertSee('Capital Back')
            ->assertSee('Your Balance: ₦0')
            ->assertSee('Invest with new deposit')
            ->assertSee('Invest using balance');
    }

    public function test_contact_form_submission_shows_confirmation(): void
    {
        $this->post('/contact', [
            'name' => 'Amina',
            'email' => 'amina@example.com',
            'message' => 'Please send more information.',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Thanks Amina, your message is awaiting admin review.');

        $this->assertDatabaseHas('user_requests', [
            'type' => UserRequest::TYPE_CONTACT,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Contact from Amina',
        ]);
    }

    public function test_flash_status_renders_as_global_top_right_toast(): void
    {
        $this->post('/contact', [
            'name' => 'Amina',
            'email' => 'amina@example.com',
            'message' => 'Please send more information.',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('data-toast', false)
            ->assertSee('fixed right-4 top-4', false)
            ->assertSee('Thanks Amina, your message is awaiting admin review.');
    }

    public function test_contact_form_requires_name_email_and_message(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_pages_expose_social_preview_metadata_and_combined_logo(): void
    {
        $imageUrl = url('images/og-capitalpath.png');

        $this->assertFileExists(public_path('images/og-capitalpath.png'));

        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title" content="CapitalPath', false)
            ->assertSee('property="og:image" content="'.$imageUrl.'"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('name="twitter:image" content="'.$imageUrl.'"', false)
            ->assertSee('images/logoipsum-custom-logo (1).svg');

        $this->get('/about')
            ->assertOk()
            ->assertSee('images/capitalpath-logo.svg');
    }
}
