<?php

namespace App\Http\Requests;

use App\Rules\NomorSeluler;
use Illuminate\Foundation\Http\FormRequest;

// Validasi nomor WhatsApp. Dipakai halaman verifikasi dan Pengaturan.
class WhatsAppNumberRequest extends FormRequest
{
    // Akses sudah dijaga middleware auth, role.chosen, dan not.blocked di route.
    public function authorize(): bool
    {
        return true;
    }

    // Kalau validasi gagal, kembali ke halaman asal formulirnya.
    protected function getRedirectUrl(): string
    {
        return route($this->routeIs('settings.*') ? 'settings.show' : 'verifikasi.show');
    }

    public function rules(): array
    {
        return [
            // 'bail' = berhenti di aturan pertama yang gagal, supaya NomorSeluler tidak menerima data aneh.
            'nomor' => ['bail', 'required', 'string', 'max:30', new NomorSeluler],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor.max' => 'Nomor WhatsApp terlalu panjang.',
        ];
    }
}
