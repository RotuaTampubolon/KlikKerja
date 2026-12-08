<?php

namespace App\Http\Requests;

use App\Enums\ContentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses Admin dijaga middleware di group route
    }
public function rules(): array
{
    return [
        'type' => ['required', Rule::enum(ContentType::class)],
        'title' => ['required', 'string', 'max:150'],
        'body' => ['required', 'string', 'max:5000'],
        'is_published' => ['boolean'],
        'sort_order' => ['integer', 'min:0'],
    ];
}

// Checkbox yang tidak dicentang tidak terkirim; sort_order kosong jadi 0
// supaya sesuai dengan kolom yang NOT NULL.
protected function prepareForValidation(): void
{
    $this->merge([
        'is_published' => $this->boolean('is_published'),
        'sort_order' => $this->input('sort_order') ?? 0,
    ]);
}
}