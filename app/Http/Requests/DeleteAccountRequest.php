<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Pengguna harus mengetik kata HAPUS persis (huruf besar), supaya tidak sekadar mengeklik.
            'confirmation' => ['required', 'in:HAPUS'],
        ];
    }

    public function messages(): array
    {
        return [
            'confirmation.required' => 'Ketik HAPUS untuk mengonfirmasi.',
            'confirmation.in' => 'Ketik HAPUS (huruf besar) untuk mengonfirmasi.',
        ];
    }
}