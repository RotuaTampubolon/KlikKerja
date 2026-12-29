<?php

namespace App\Http\Requests;

use App\Enums\JobType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\WageUnit;
use App\Models\JobPosting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

// Aturan isian lowongan, dipakai bersama oleh halaman web dan REST API.
class JobPostingRequest extends FormRequest
{
    // Saat mengubah, hanya pemilik lowongan yang boleh. Saat membuat, tidak ada lowongan di URL.
    public function authorize(): bool
    {
        $job = $this->lowongan();

        return $job === null || (int) $job->user_id === (int) $this->user()->id;
    }

    // PATCH hanya mengirim kolom yang berubah. Sisanya diisi dari data tersimpan,
    // supaya aturan di bawah tetap memeriksa lowongan secara utuh.
    protected function prepareForValidation(): void
    {
        if (! $this->isMethod('PATCH')) {
            return;
        }

        $lama = Arr::only($this->lowongan()->getAttributes(), array_keys($this->rules()));
        $lama['start_time'] = substr($lama['start_time'], 0, 5);
        $lama['end_time'] = substr($lama['end_time'], 0, 5);

        $this->mergeIfMissing($lama);
    }

    public function rules(): array
    {
        // Lowongan lama boleh disimpan ulang tanpa mengganti tanggalnya yang sudah lewat.
        $tanggalTetap = $this->lowongan() !== null && $this->input('work_date') === $this->lowongan()->work_date;

        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'worker_count' => ['required', 'integer', 'min:1'],
            'job_type' => ['required', Rule::enum(JobType::class)],
            'work_date' => ['bail', 'required', 'date_format:Y-m-d', ...($tanggalTetap ? [] : ['after_or_equal:today'])],
            'start_time' => ['bail', 'required', 'date_format:H:i'],
            'end_time' => ['bail', 'required', 'date_format:H:i', 'after:start_time'],
            'wage' => ['required', 'numeric', 'decimal:0,2', 'min:1'],
            'wage_unit' => ['required', Rule::enum(WageUnit::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'payment_time' => ['required', Rule::enum(PaymentTime::class)],
            'location_detail' => ['required', 'string'],
        ];
    }

    // Kategori dan upah terkunci begitu ada pelamar: mereka melamar berdasarkan isi itu.
    public function after(): array
    {
        return [function (Validator $validator) {
            $job = $this->lowongan();

            if ($job === null || $validator->errors()->isNotEmpty() || ! $job->applications()->exists()) {
                return;
            }

            $terkunci = [
                'category_id' => ['Kategori', (int) $this->input('category_id') !== (int) $job->category_id],
                'wage_unit' => ['Satuan upah', $this->input('wage_unit') !== $job->wage_unit->value],
                'wage' => ['Upah', number_format((float) $this->input('wage'), 2, '.', '') !== number_format((float) $job->wage, 2, '.', '')],
            ];

            foreach ($terkunci as $kolom => [$nama, $berubah]) {
                if ($berubah) {
                    $validator->errors()->add($kolom, "{$nama} tidak dapat diubah karena lowongan sudah memiliki pelamar.");
                }
            }
        }];
    }

    public function messages(): array
    {
        return [
            'work_date.date_format' => 'Tanggal kerja harus menggunakan format YYYY-MM-DD.',
            'work_date.after_or_equal' => 'Tanggal kerja tidak boleh sebelum hari ini.',
            'start_time.date_format' => 'Jam mulai harus menggunakan format HH:MM.',
            'end_time.date_format' => 'Jam selesai harus menggunakan format HH:MM.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }

    private function lowongan(): ?JobPosting
    {
        return $this->route('jobPosting');
    }
}
