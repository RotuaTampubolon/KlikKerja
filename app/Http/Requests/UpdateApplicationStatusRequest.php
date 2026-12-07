<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // kepemilikan dicek di controller lewat policy
    }

    public function rules(): array
    {
        return [
            // Pemberi Kerja hanya boleh memutuskan: terima atau tolak.
            'status' => ['required', Rule::in([
                ApplicationStatus::Accepted->value,
                ApplicationStatus::Rejected->value,
            ])],
        ];
    }
}