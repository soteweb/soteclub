<?php

namespace Tests\Feature;

use App\Models\User;
use App\Rules\Turnstile;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SecurityAndCloudflareAuditTest extends TestCase
{
    use DatabaseTransactions;

    public function test_security_headers_are_present_in_responses(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Content-Security-Policy');
    }

    public function test_edge_cache_control_headers_prevent_cloudflare_caching_on_private_routes(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
        $response->assertHeader('Pragma', 'no-cache');
    }

    public function test_cloudflare_real_ip_restoration_from_cf_connecting_ip(): void
    {
        $fakeCloudflareIp = '203.0.113.195';

        $response = $this->withHeaders([
            'CF-Connecting-IP' => $fakeCloudflareIp,
        ])->get(route('login'));

        $response->assertStatus(200);
        $this->assertEquals($fakeCloudflareIp, request()->server->get('REMOTE_ADDR'));
    }

    public function test_turnstile_rule_allows_testing_bypass(): void
    {
        $rule = new Turnstile;
        $passed = true;

        $rule->validate('cf-turnstile-response', 'test-token', function () use (&$passed) {
            $passed = false;
        });

        $this->assertTrue($passed);
    }

    public function test_turnstile_rule_validates_against_cloudflare_endpoint_when_configured(): void
    {
        config(['services.turnstile.secret_key' => '1x0000000000000000000000000000000AA']);

        // Simular respuesta exitosa de Cloudflare
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        // Ejecutar en entorno local simulado
        app()->detectEnvironment(fn () => 'local');

        $rule = new Turnstile;
        $passed = true;

        $rule->validate('cf-turnstile-response', 'dummy-token', function () use (&$passed) {
            $passed = false;
        });

        $this->assertTrue($passed);

        // Restaurar entorno de testing
        app()->detectEnvironment(fn () => 'testing');
    }

    public function test_turnstile_rule_fails_when_cloudflare_rejects_token(): void
    {
        config(['services.turnstile.secret_key' => '1x0000000000000000000000000000000AA']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        app()->detectEnvironment(fn () => 'local');

        $rule = new Turnstile;
        $failedMessage = null;

        $rule->validate('cf-turnstile-response', 'bad-token', function ($message) use (&$failedMessage) {
            $failedMessage = $message;
        });

        $this->assertNotNull($failedMessage);

        app()->detectEnvironment(fn () => 'testing');
    }
}
