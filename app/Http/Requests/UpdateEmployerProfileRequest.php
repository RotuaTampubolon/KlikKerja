<?php

namespace App\Http\Requests;

use App\Enums\AccountType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployerProfileRequest extends FormRequest
{
    // Akses dijaga middleware route (auth, role.chosen). Perannya dicek di controller.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Rule::enum: hanya nilai yang ada di enum AccountType yang diterima.
            'account_type' => ['required', Rule::enum(AccountType::class)],
            'display_name' => ['required', 'string', 'max:100'],
            'additional_info' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'account_type.required' => 'Jenis akun wajib dipilih.',
            'display_name.required' => 'Nama wajib diisi.',
            'display_name.max' => 'Nama maksimal 100 karakter.',
            'additional_info.max' => 'Info tambahan maksimal 500 karakter.',
        ];
    }
}