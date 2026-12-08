<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingTest extends TestCase
{
    public function test_les_donnees_structurees_sont_un_json_ld_valide(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m));
        $data = json_decode($m[1], true);
        $this->assertSame('https://schema.org', $data['@context'] ?? null);
        $this->assertSame('Organization', $data['@type'] ?? null);
    }

    /** La page contient un jeton CSRF propre au visiteur : un CDN ne doit jamais la partager. */
    public function test_l_accueil_n_est_pas_stocke_par_un_cache_partage(): void
    {
        $response = $this->get('/')->assertOk();

        $this->assertTrue($response->headers->hasCacheControlDirective('private'));
        $this->assertFalse($response->headers->hasCacheControlDirective('public'));
        $this->assertFalse($response->headers->hasCacheControlDirective('max-age'));
    }
}
