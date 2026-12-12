<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    /** Aucun appel réel : l'API RapidPharma est remplacée par les tests qui en ont besoin. */
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['rapidpharma.api.url' => 'https://api.test/api/v1']);
    }

    /** API simulée : chaque test ne décrit que ses réponses ; le reste répond par les tarifs par défaut. */
    protected function fakeApi(array $responses = []): void
    {
        Http::fake($responses + ['https://api.test/api/v1/public/pricing' => Http::response(['data' => config('rapidpharma.pricing_fallback')])]);
    }
}
