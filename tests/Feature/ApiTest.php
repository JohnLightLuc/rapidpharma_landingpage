<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Tarifs, pharmacies de garde et box lus dans l'API RapidPharma. */
class ApiTest extends TestCase
{
    private const API = 'https://api.test/api/v1';

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_les_tarifs_viennent_de_l_api(): void
    {
        Http::fake([self::API.'/public/pricing' => Http::response(['data' => [
            'search_price' => 150,
            'reservation' => ['enabled' => true, 'fee' => 200, 'pharmacy_share' => 40, 'hold_hours' => 6],
            'plans' => [
                ['key' => 'mensuel', 'label' => 'Mensuel', 'price' => 600, 'months' => 1, 'services' => ['Recherches illimitées']],
                ['key' => 'annuel', 'label' => 'Annuel', 'price' => 5000, 'months' => 12, 'services' => ['Recherches illimitées', 'Rappels de médication']],
            ],
        ]])]);

        $this->get('/')->assertOk()
            ->assertSee('150 F')->assertSee('200 F')->assertSee('dès 600 F')->assertSee('5 000 F')
            ->assertSee('40 % de chaque frais de réservation')->assertSee('Produits gardés 6 h')
            ->assertSee('Annuel : en plus, rappels de médication.')
            ->assertSee('Les 150 F de la recherche sont recrédités')
            ->assertDontSee('1 250 F');

        $this->get('/');
        Http::assertSentCount(1); // en cache
    }

    public function test_sans_reservation_la_carte_disparait(): void
    {
        $pricing = config('rapidpharma.pricing_fallback');
        $pricing['reservation']['enabled'] = false;
        Http::fake([self::API.'/public/pricing' => Http::response(['data' => $pricing])]);

        $this->get('/')->assertOk()->assertDontSee('Frais de réservation')->assertDontSee('de chaque frais de réservation');
    }

    public function test_api_injoignable_la_page_garde_les_derniers_tarifs_connus(): void
    {
        $up = true;
        Http::fake([self::API.'/public/pricing' => function () use (&$up) {
            return $up ? Http::response(['data' => ['search_price' => 120] + config('rapidpharma.pricing_fallback')]) : Http::response('', 500);
        }]);
        $this->get('/')->assertSee('120 F');

        $up = false;
        $this->travel(11)->minutes();
        $this->get('/')->assertOk()->assertSee('120 F'); // dernière réponse connue

        Cache::flush();
        $this->get('/')->assertOk()->assertSee('100 F')->assertSee('1 250 F'); // valeurs par défaut
    }

    public function test_pharmacies_de_garde_autour_du_visiteur(): void
    {
        $this->fakeApi([
            self::API.'/public/garde*' => Http::response(['data' => [['name' => 'Pharmacie Alpha', 'distance_km' => 0.4]], 'published_at' => null]),
        ]);

        $this->getJson('/a-proximite/garde?lat=5.34567&lng=-4.01234')->assertOk()->assertJsonPath('data.0.name', 'Pharmacie Alpha')->assertHeader('Cache-Control', 'no-store, private');
        Http::assertSent(fn ($request) => $request->url() === self::API.'/public/garde?lat=5.35&lng=-4.01');

        $this->getJson('/a-proximite/garde?lat=5.3459&lng=-4.0098')->assertOk(); // même quartier : en cache
        Http::assertSentCount(1);
    }

    public function test_box_par_commune_et_erreurs(): void
    {
        Http::fake([self::API.'/public/boxes*' => Http::response(['data' => []])]);

        $this->getJson('/a-proximite/box?q=Cocody')->assertOk()->assertJsonPath('data', []);
        Http::assertSent(fn ($request) => $request->url() === self::API.'/public/boxes?q=Cocody');
        $this->getJson('/a-proximite/box?lat=48.8&lng=2.3')->assertJsonValidationErrors(['lat', 'lng']);
        $this->get('/a-proximite/autre')->assertNotFound();

        Http::fake([self::API.'/*' => Http::response('', 500)]);
        $this->getJson('/a-proximite/garde?q=Plateau')->assertStatus(503)->assertJsonPath('message', 'La recherche est momentanément indisponible. Réessayez dans quelques minutes.');
    }

    public function test_inscription_des_pharmacies_dans_l_espace_web(): void
    {
        $this->fakeApi();
        config(['rapidpharma.urls.web_app' => 'https://pharmacie.test/']);

        $this->get('/')->assertSee('href="https://pharmacie.test/inscription"', false)->assertSee('Inscrire ma pharmacie');
    }
}
