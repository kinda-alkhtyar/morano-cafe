<?php

namespace Tests\Feature;

use App\Http\Middleware\DemoProtection;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class DemoProtectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['demo.enabled' => true, 'demo.password' => 'test-only-password', 'session.driver' => 'array', 'cache.default' => 'array']);
        Route::middleware('web')->get('/demo-test-content', fn () => 'Protected content');
    }

    public function test_all_public_and_admin_pages_are_gated(): void
    {
        foreach (['/', '/speisekarte', '/angebote', '/ueber-uns', '/kontakt', '/impressum', '/datenschutz', '/sitemap.xml', '/robots.txt', '/admin/login'] as $path) {
            $this->get($path)->assertRedirect(route('demo.login'));
        }
        $this->getJson('/speisekarte')->assertUnauthorized();
        $this->get('/demo')->assertOk()->assertSee('Private Vorschau')->assertSee('noindex');
        $this->get('/demo?lang=fa')->assertOk()->assertSee('پیش‌نمایش خصوصی')->assertSee('dir="rtl"', false);
    }

    public function test_login_restores_path_and_password_rotation_revokes_access(): void
    {
        $this->get('/demo-test-content?lang=de')->assertRedirect();
        $this->post('/demo', ['password' => 'test-only-password'])->assertRedirect('/demo-test-content?lang=de')
            ->assertSessionHas('demo_authenticated', DemoProtection::fingerprint());
        $this->get('/demo-test-content')->assertOk()->assertSee('Protected content')
            ->assertHeader('Cache-Control', 'no-store, private');
        config(['demo.password' => 'rotated-password']);
        $this->get('/demo-test-content')->assertRedirect(route('demo.login'));
    }

    public function test_incorrect_passwords_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/demo', ['password' => 'incorrect'])->assertStatus(422)->assertSessionMissing('demo_authenticated');
        }
        $this->post('/demo', ['password' => 'test-only-password'])->assertStatus(429)->assertHeader('Retry-After');
        $this->travel(61)->seconds();
        $this->post('/demo', ['password' => 'test-only-password'])->assertRedirect('/');
    }

    public function test_missing_password_fails_closed_and_switch_disables_gate(): void
    {
        config(['demo.password' => '']);
        $this->post('/demo', ['password' => ''])->assertStatus(422);
        $this->get('/demo-test-content')->assertRedirect();
        config(['demo.enabled' => false]);
        $this->get('/demo-test-content')->assertOk();
        $this->get('/demo')->assertRedirect('/');
    }

    public function test_external_intended_url_is_rejected(): void
    {
        $this->withSession(['demo_intended' => '//example.com'])->post('/demo', ['password' => 'test-only-password'])->assertRedirect('/');
    }
}
