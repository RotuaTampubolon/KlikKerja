<?php

namespace App\Http\Requests;

use App\Enums\JobType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\WageUnit;
use App\Models\JobPosting;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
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
            // Judul menjadi alamat halaman lowongan. Tanpa huruf atau angka alamatnya kosong dan halaman daftar rusak.
            'title' => ['bail', 'required', 'string', 'max:255', function (string $kolom, mixed $judul, Closure $gagal) {
                if (Str::slug($judul) === '') {
                    $gagal('Judul harus memuat huruf atau angka.');
                }
            }],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:5000'],
            'worker_count' => ['required', 'integer', 'min:1', 'max:1000'],
            'job_type' => ['required', Rule::enum(JobType::class)],
            'work_date' => ['bail', 'required', 'date_format:Y-m-d', ...($tanggalTetap ? [] : ['after_or_equal:today'])],
            'start_time' => ['bail', 'required', 'date_format:H:i'],
            // Jam selesai yang lebih awal dari jam mulai berarti kerja malam, selesai keesokan harinya.
            'end_time' => ['bail', 'required', 'date_format:H:i', 'different:start_time'],
            'wage' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:1000000000'],
            'wage_unit' => ['required', Rule::enum(WageUnit::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'payment_time' => ['required', Rule::enum(PaymentTime::class)],
            'location_detail' => ['required', 'string', 'max:1000'],
        ];
    }

    // Kategori dan upah terkunci begitu ada pelamar: mereka melamar berdasarkan isi itu.
    // Jumlah pekerja tidak boleh di bawah yang sudah diterima.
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

            $diterima = $job->jumlahDiterima();
            if ((int) $this->input('worker_count') < $diterima) {
                $validator->errors()->add('worker_count', "Jumlah pekerja tidak bisa kurang dari {$diterima} orang yang sudah diterima.");
            }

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
            'required' => ':Attribute wajib diisi.',
            'exists' => ':Attribute yang dipilih tidak ditemukan.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'decimal' => ':Attribute paling banyak dua angka di belakang koma.',
            'min' => ':Attribute minimal :min.',
            'max' => ':Attribute maksimal :max karakter.',
            'worker_count.max' => 'Jumlah pekerja maksimal 1.000 orang.',
            'wage.max' => 'Upah maksimal Rp1.000.000.000.',
            'work_date.date_format' => 'Tanggal kerja harus menggunakan format YYYY-MM-DD.',
            'work_date.after_or_equal' => 'Tanggal kerja tidak boleh sebelum hari ini.',
            'start_time.date_format' => 'Jam mulai harus menggunakan format HH:MM.',
            'end_time.date_format' => 'Jam selesai harus menggunakan format HH:MM.',
            'end_time.different' => 'Jam selesai tidak boleh sama dengan jam mulai.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'category_id' => 'kategori',
            'region_id' => 'wilayah',
            'description' => 'deskripsi',
            'requirements' => 'persyaratan',
            'worker_count' => 'jumlah pekerja',
            'job_type' => 'jenis pekerjaan',
            'work_date' => 'tanggal kerja',
            'start_time' => 'jam mulai',
            'end_time' => 'jam selesai',
            'wage' => 'upah',
            'wage_unit' => 'satuan upah',
            'payment_method' => 'metode pembayaran',
            'payment_time' => 'waktu pembayaran',
            'location_detail' => 'detail lokasi',
        ];
    }

    private function lowongan(): ?JobPosting
    {
        return $this->route('jobPosting');
    }
}
