<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nom' => trim(strip_tags((string) $this->input('nom'))),
            'contact' => trim((string) $this->input('contact')),
            'message' => trim(strip_tags((string) $this->input('message'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:2', 'max:120'],
            'contact' => ['required', 'string', 'max:120', function ($attr, $value, $fail) {
                $email = filter_var($value, FILTER_VALIDATE_EMAIL);
                $phone = preg_match('/^(\+?225)?\s*0?\d(?:[\s.-]?\d){8,9}$/', $value);
                if (! $email && ! $phone) {
                    $fail('Indiquez un téléphone (10 chiffres) ou un e-mail valide.');
                }
            }],
            'profil' => ['nullable', 'in:Patient,Pharmacie,Partenaire,Autre'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
            '_ts' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Indiquez votre nom.',
            'nom.min' => 'Votre nom doit contenir au moins 2 caractères.',
            'contact.required' => 'Indiquez un téléphone ou un e-mail.',
            'message.required' => 'Écrivez votre message.',
            'message.min' => 'Votre message est trop court (10 caractères minimum).',
            'message.max' => 'Votre message est trop long (3 000 caractères maximum).',
            'consent.accepted' => 'Merci d\'accepter l\'utilisation de vos données pour traiter votre demande.',
        ];
    }
}
