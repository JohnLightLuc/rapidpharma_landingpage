<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ContactTest extends TestCase
{
    private function envoyer(array $champs = [], int $age = 60): TestResponse
    {
        return $this->from('/')->post('/contact', $champs + [
            'nom' => 'Awa',
            'contact' => '0700000000',
            'profil' => 'Pharmacie',
            'message' => 'Je souhaite inscrire mon officine.',
            'consent' => 'on',
            '_ts' => encrypt(now()->timestamp - $age),
        ]);
    }

    private function messagesEnvoyes(): int
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()->count();
    }

    private function assertRefuseAvecSaisieConservee(TestResponse $response): void
    {
        $response->assertRedirect()->assertSessionHasErrors()->assertSessionMissing('contact_ok');
        $this->assertSame(0, $this->messagesEnvoyes());

        $this->get('/')
            ->assertSee('role="alert"', false)
            ->assertSee('Je souhaite inscrire mon officine.');
    }

    public function test_un_message_valide_est_envoye_a_l_equipe(): void
    {
        config(['rapidpharma.contact_email' => 'equipe@example.test']);

        $this->envoyer()->assertRedirect('/')->assertSessionHas('contact_ok');

        $this->assertSame(1, $this->messagesEnvoyes());
        $mail = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        $this->assertSame('equipe@example.test', $mail->getTo()[0]->getAddress());
        $this->assertStringContainsString('0700000000', $mail->getTextBody());
        $this->assertStringContainsString('Je souhaite inscrire mon officine.', $mail->getTextBody());
    }

    public function test_le_message_arrive_aussi_dans_le_back_office(): void
    {
        config(['rapidpharma.api.key' => 'cle-landing']);
        Http::fake(['https://api.test/api/v1/public/contact' => Http::response(['data' => ['ref' => 'CT-2612-04821']], 201)]);

        $this->envoyer()->assertRedirect('/')->assertSessionHas('contact_ok');

        Http::assertSent(fn ($request) => $request->hasHeader('X-Landing-Key', 'cle-landing')
            && $request->data() === ['name' => 'Awa', 'contact' => '0700000000', 'profile' => 'pharmacie', 'message' => 'Je souhaite inscrire mon officine.']);
        $mail = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        $this->assertStringContainsString('CT-2612-04821', $mail->getSubject());
    }

    public function test_si_l_e_mail_echoue_le_back_office_suffit(): void
    {
        config(['rapidpharma.api.key' => 'cle-landing', 'mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);
        Http::fake(['https://api.test/api/v1/public/contact' => Http::response(['data' => ['ref' => 'CT-2612-04821']], 201)]);

        $this->envoyer()->assertRedirect('/')->assertSessionHas('contact_ok');
    }

    public function test_si_le_back_office_echoue_l_e_mail_suffit(): void
    {
        config(['rapidpharma.api.key' => 'cle-landing']);
        Http::fake(['https://api.test/api/v1/public/contact' => Http::response(['error' => 'landing_key'], 403)]);

        $this->envoyer()->assertRedirect('/')->assertSessionHas('contact_ok');
        $this->assertSame(1, $this->messagesEnvoyes());
    }

    public function test_une_panne_smtp_est_signalee_au_visiteur(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => '127.0.0.1',
            'mail.mailers.smtp.port' => 1, // aucun serveur n'écoute : vraie erreur de connexion
        ]);

        $this->assertRefuseAvecSaisieConservee($this->envoyer());
    }

    public function test_une_page_ouverte_depuis_plus_de_deux_heures_demande_un_nouvel_envoi(): void
    {
        $this->assertRefuseAvecSaisieConservee($this->envoyer(age: 7300));
    }

    public function test_un_renvoi_trop_rapide_n_est_pas_annonce_comme_envoye(): void
    {
        $this->assertRefuseAvecSaisieConservee($this->envoyer(age: 0));
    }

    public function test_une_panne_de_turnstile_conserve_la_saisie(): void
    {
        config(['rapidpharma.turnstile.secret_key' => 'secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::failedConnection()]);

        $this->assertRefuseAvecSaisieConservee($this->envoyer());
    }

    public function test_le_profil_choisi_est_conserve_apres_une_erreur(): void
    {
        $this->envoyer(['message' => 'court']);

        $html = $this->get('/')->getContent();
        $this->assertMatchesRegularExpression('/value="Pharmacie"[^>]*\schecked/', $html);
        $this->assertDoesNotMatchRegularExpression('/value="Patient"[^>]*\schecked/', $html);
    }

    public function test_un_robot_qui_remplit_le_pot_de_miel_croit_avoir_reussi(): void
    {
        $this->envoyer(['website' => 'https://spam.example'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_ok');

        $this->assertSame(0, $this->messagesEnvoyes());
    }

    /** Le service worker garde les pages pour le mode hors ligne, sauf celles marquées no-store. */
    public function test_une_page_contenant_la_saisie_du_visiteur_n_est_jamais_stockee(): void
    {
        $this->envoyer(['message' => 'court']);

        $this->assertTrue($this->get('/')->headers->hasCacheControlDirective('no-store'));
        $this->assertFalse($this->get('/')->headers->hasCacheControlDirective('no-store'));
    }
}
