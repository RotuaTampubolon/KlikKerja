<?php

namespace App\Http\Requests;

use App\Enums\SupportTicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupportTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses Admin dijaga middleware di group route
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(SupportTicketStatus::class)],
            'assigned_to' => ['nullable', 'integer', 'exists:admins,id'],
            'admin_reply' => [
                Rule::requiredIf(fn () => $this->ditandaiSelesai() || $this->route('ticket')->admin_reply !== null),
                'nullable', 'string', 'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_reply.required' => $this->ditandaiSelesai()
                ? 'Balasan wajib diisi sebelum tiket ditandai Selesai.'
                : 'Balasan yang sudah dikirim tidak dapat dikosongkan.',
        ];
    }

    public function attributes(): array
    {
        return ['admin_reply' => 'balasan'];
    }

    private function ditandaiSelesai(): bool
    {
        return $this->input('status') === SupportTicketStatus::Resolved->value;
    }
}
