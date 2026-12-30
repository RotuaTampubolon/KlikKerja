<?php

namespace App\Models;

use App\Enums\RegionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'type', 'parent_id'])]
class Region extends Model
{
    /** Relasi yang dimuat bersama daftar lowongan supaya label() tidak menjalankan query per baris. */
    public const DENGAN_INDUK = 'region.parent.parent.parent';

    protected function casts(): array
    {
        return [
            'type' => RegionType::class,
        ];
    }

    /**
     * Relasi ke wilayah induk.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'parent_id');
    }

    /**
     * Relasi ke wilayah turunan.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Region::class, 'parent_id');
    }

    /**
     * Relasi ke lowongan yang berada di wilayah ini.
     */
    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    /**
     * Relasi ke profil pemberi kerja yang berada di wilayah ini.
     */
    public function employerProfiles(): HasMany
    {
        return $this->hasMany(EmployerProfile::class);
    }

    /**
     * Nama lengkap sampai provinsi, mis. "Medan Baru, Medan, Sumatera Utara".
     */
    public function label(): string
    {
        $nama = [];

        for ($wilayah = $this; $wilayah; $wilayah = $wilayah->parent) {
            $nama[] = $wilayah->name;
        }

        return implode(', ', $nama);
    }

    /**
     * Seperti label(), tetapi tanpa kecamatan dan kelurahan: dipakai untuk domisili orang di halaman publik.
     */
    public function labelKota(): string
    {
        $wilayah = $this;

        while ($wilayah->parent && in_array($wilayah->type, [RegionType::District, RegionType::Village], true)) {
            $wilayah = $wilayah->parent;
        }

        return $wilayah->label();
    }

    /**
     * Provinsi beserta kabupaten/kotanya (relasi children), untuk pilihan yang dikelompokkan per provinsi.
     */
    public static function perProvinsi(): Collection
    {
        return static::where('type', RegionType::Province->value)
            ->with(['children' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    /**
     * ID dari provinsi sampai wilayah $id, supaya formulir bisa menampilkan lagi pilihan bertingkatnya.
     */
    public static function jalur(mixed $id): array
    {
        $jalur = [];

        for ($wilayah = static::find((int) $id); $wilayah; $wilayah = $wilayah->parent) {
            array_unshift($jalur, $wilayah->id);
        }

        return $jalur;
    }

    /**
     * ID wilayah ini beserta seluruh turunannya, supaya memilih provinsi
     * juga menemukan lowongan di kota, kecamatan, dan kelurahannya.
     */
    public static function withDescendantIds(int $id): array
    {
        $all = [$id];
        $level = [$id];

        // Paling dalam empat tingkat: provinsi, kabupaten/kota, kecamatan, kelurahan.
        while ($level !== []) {
            $level = static::whereIn('parent_id', $level)->whereNotIn('id', $all)->pluck('id')->all();
            $all = [...$all, ...$level];
        }

        return $all;
    }
}
