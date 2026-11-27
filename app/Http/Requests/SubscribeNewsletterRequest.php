<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscribeNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            // Honeypot field: real users leave it empty. Bots that fill it
            // receive a fake success response without being subscribed.
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }
}
