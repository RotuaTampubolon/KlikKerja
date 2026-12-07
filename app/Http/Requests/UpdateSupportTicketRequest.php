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
        ];
    }
}