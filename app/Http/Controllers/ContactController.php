<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        // Anti-spam 1 : pot de miel rempli → on répond « OK » sans rien envoyer.
        if ($request->filled('website')) {
            return $this->ok();
        }

        // Anti-spam 2 : piège temporel (formulaire soumis en moins de 3 s ou après 2 h).
        // Un vrai visiteur peut être concerné : on le lui dit et on garde sa saisie.
        try {
            $elapsed = now()->timestamp - (int) decrypt($request->input('_ts'));
        } catch (\Throwable) {
            $elapsed = -1;
        }
        if ($elapsed < 3 || $elapsed > 7200) {
            return $this->echec('_ts', "Votre message n'a pas été envoyé : le formulaire a expiré ou a été renvoyé trop vite. Patientez quelques secondes puis renvoyez-le.");
        }

        // Anti-spam 3 : Cloudflare Turnstile, si configuré (clé secrète lue côté serveur uniquement).
        if ($secret = config('rapidpharma.turnstile.secret_key')) {
            try {
                $human = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $request->input('cf-turnstile-response'),
                    'remoteip' => $request->ip(),
                ])->json('success');
            } catch (ConnectionException $e) {
                Log::error('Vérification Turnstile injoignable', ['error' => $e->getMessage()]);
                $human = false;
            }
            if (! $human) {
                return $this->echec('captcha', 'La vérification anti-robot a échoué. Réessayez.');
            }
        }

        $data = $request->safe()->only(['nom', 'contact', 'profil', 'message']);

        try {
            Mail::raw(
                "Nom : {$data['nom']}\nContact : {$data['contact']}\nProfil : ".($data['profil'] ?? '-')."\n\n{$data['message']}",
                fn ($m) => $m->to(config('rapidpharma.contact_email'))->subject('[RapidPharma] Contact · '.($data['profil'] ?? 'Site'))
            );
        } catch (\Throwable $e) {
            Log::error('Envoi du message de contact impossible', ['error' => $e->getMessage()]);

            return $this->echec('envoi', "Votre message n'a pas pu être envoyé. Réessayez dans quelques minutes ou écrivez à ".config('rapidpharma.contact_email').'.');
        }

        return $this->ok();
    }

    private function echec(string $cle, string $message)
    {
        return back()->withInput()->withErrors([$cle => $message])->withFragment('contact-form');
    }

    private function ok()
    {
        return back()->with('contact_ok', true);
    }
}
