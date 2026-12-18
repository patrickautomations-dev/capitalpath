<?php

namespace Tests\Feature;

use App\Models\UserRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Your gateway to global trading success.')
            ->assertSee('Empowering traders, one decision at a time.')
            ->assertSee('Chart your course to financial freedom.')
            ->assertSee('Tools that remove hesitation from the process.')
            ->assertSee('Put your capital on a clear path.')
            ->assertSee('data-hero-carousel', false)
            ->assertSee('data-hero-slide', false)
            ->assertSee('data-hero-panel', false)
            ->assertSee('data-hero-dot', false)
            ->assertSee('data-page-loader', false)
            ->assertSee('images/capitalpath-icon.svg')
            ->assertSee('images/crypto-hero-poster.jpg')
            ->assertSee('images/steps-background.jpg')
            ->assertDontSee('videos/crypto-hero.mp4')
            ->assertSee('data-mobile-menu-toggle', false)
            ->assertSee('id="public-mobile-menu"', false)
            ->assertSee('translate-x-full', false)
            ->assertSee('min-h-[92svh]', false)
            ->assertSee('Markets we cover')
            ->assertSee('Testimonials')
            ->assertSee('Seven steps from signup to withdrawal.')
            ->assertSee('A wider view of the platform.')
            ->assertSee('Clearer decisions, in their own words.')
            ->assertSee('data-testimonial-avatar', false)
            ->assertSee('images/testimonials/claudia.jpg')
            ->assertSee('images/testimonials/crian.jpg')
            ->assertSee('images/testimonials/jenny.jpg')
            ->assertSee('images/testimonials/malcome.jpg')
            ->assertSee('images/testimonials/mike.jpg')
            ->assertSee('Claudia Bennett')
            ->assertSee('Crian Whitfield')
            ->assertSee('Jenny Alvarez')
            ->assertSee('Malcome Reid')
            ->assertSee('Mike Harrison')
            ->assertDontSee('CapitalPath overview')
            ->assertDontSee('Today in your workspace')
            ->assertDontSee('Workspace snapshot')
            ->assertDontSee('One balance');
    }

    public function test_public_content_pages_render(): void
    {
        foreach ([
            '/about' => 'About CapitalPath',
            '/how-it-works' => 'How CapitalPath works',
            '/copy-trading' => 'Copy trading with boundaries',
            '/security' => 'Security and visibility',
            '/faq' => 'Frequently asked questions',
            '/blogs' => 'CapitalPath insights',
            '/investment/plan' => 'Investment plans',
            '/contact' => 'Contact CapitalPath',
        ] as $uri => $heading) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_market_pages_render(): void
    {
        foreach ([
            '/crypto' => 'Cryptocurrency',
            '/precious-metals' => 'Precious Metals',
            '/stock-options' => 'Stock Options',
            '/futures' => 'Futures',
            '/green-energy' => 'Green Energy',
        ] as $uri => $heading) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('Review before you move.');
        }
    }

    public function test_newsletter_subscription_is_recorded(): void
    {
        $this->post('/newsletter', ['email' => 'reader@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Thanks for subscribing. Market notes will arrive at reader@example.com.');

        $this->assertDatabaseHas('user_requests', [
            'type' => UserRequest::TYPE_NEWSLETTER,
            'status' => UserRequest::STATUS_PENDING,
            'title' => 'Newsletter subscription',
            'method' => 'reader@example.com',
        ]);
    }

    public function test_newsletter_requires_a_valid_email(): void
    {
        $this->post('/newsletter', ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');
    }

    public function test_landing_page_renders_tradingview_widgets(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('embed-widget-advanced-chart.js')
            ->assertSee('embed-widget-forex-cross-rates.js')
            ->assertSee('embed-widget-crypto-coins-heatmap.js')
            ->assertSee('COINBASE:BTCUSD');
    }

    public function test_public_pages_do_not_use_gradients(): void
    {
        foreach (['/', '/about', '/how-it-works', '/copy-trading', '/security', '/faq', '/blogs', '/investment/plan', '/contact', '/crypto', '/precious-metals', '/stock-options', '/futures', '/green-energy'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertDontSee('bg-gradient')
                ->assertDontSee('linear-gradient');
        }
    }

    public function test_investment_plan_page_renders_public_navigation(): void
    {
        $this->get(route('investment.plan'))
            ->assertOk()
            ->assertSee('Choose a plan that fits your goals')
            ->assertSee('All Right Reserved')
            ->assertSee('How it Works');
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
            ->assertSee('Invest using balance')
            ->assertSee('data-invest-balance="investment-amount-beginner"', false)
            ->assertSee('data-invest-panel', false)
            ->assertSee('-translate-y-full', false)
            ->assertSee('Investment amount')
            ->assertSee('name="amount"', false)
            ->assertSee('Submit investment');
    }

    public function test_contact_form_submission_shows_confirmation(): void
    {
        $this->post('/contact', [
            'name' => 'Amina',
            'email' => 'amina@example.com',
            'message' => 'Please send more information.',
        ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Thank you, Amina. Your message has been received and our team will respond shortly.');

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
            ->assertSee('Thank you, Amina. Your message has been received and our team will respond shortly.');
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
        $this->assertFileExists(public_path('images/capitalpath-icon.svg'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));

        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:title" content="CapitalPath', false)
            ->assertSee('property="og:image" content="'.$imageUrl.'"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('name="twitter:image" content="'.$imageUrl.'"', false)
            ->assertSee('images/capitalpath-icon.svg')
            ->assertSee('favicon.ico');

        $this->get('/about')
            ->assertOk()
            ->assertSee('images/capitalpath-logo-white.svg');
    }
}
