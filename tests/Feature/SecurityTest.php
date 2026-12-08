<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityTest extends TestCase
{
    public function test_une_page_introuvable_a_les_en_tetes_de_securite(): void
    {
        $this->get('/page-inexistante')
            ->assertNotFound()
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_changer_x_forwarded_for_ne_contourne_pas_la_limite_d_envois(): void
    {
        $envoi = fn (int $i) => $this
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->withHeader('X-Forwarded-For', "198.51.100.$i")
            ->post('/contact');

        foreach (range(1, 5) as $i) {
            $envoi($i)->assertRedirect();
        }
        $envoi(6)->assertTooManyRequests();
    }

    public function test_le_https_annonce_par_un_proxy_local_est_reconnu(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeader('X-Forwarded-Proto', 'https')
            ->get('/')
            ->assertHeader('Strict-Transport-Security');
    }

    /** Sinon Safari demande le CSS, le JS et les liens en https au serveur local, qui ne le gère pas. */
    public function test_le_passage_force_en_https_n_est_demande_que_sur_une_page_https(): void
    {
        $csp = fn (string $url) => $this->get($url)->headers->get('Content-Security-Policy');

        $this->assertStringNotContainsString('upgrade-insecure-requests', $csp('http://localhost/'));
        $this->assertStringContainsString('upgrade-insecure-requests', $csp('https://localhost/'));
    }
}
