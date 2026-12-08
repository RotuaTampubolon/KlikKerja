{{-- $experience = model saat mengubah; kosong saat menambah --}}
@php $exp = $experience ?? null; @endphp

<div class="space-y-3">
    <label class="block">
        <span class="block text-xs font-medium text-gray-700">Jabatan / jenis pekerjaan *</span>
        <input type="text" name="title" required maxlength="100" value="{{ $exp?->title }}"
               placeholder="Contoh: Penjaga Toko, Kurir Harian"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
    </label>

    <label class="block">
        <span class="block text-xs font-medium text-gray-700">Tempat bekerja</span>
        <input type="text" name="workplace" maxlength="100" value="{{ $exp?->workplace }}"
               placeholder="Contoh: Warung Maju Jaya (opsional)"
               class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
    </label>

    <div class="grid gap-3 sm:grid-cols-2">
        <label class="block">
            <span class="block text-xs font-medium text-gray-700">Tanggal mulai</span>
            <input type="date" name="started_at" value="{{ $exp?->started_at?->format('Y-m-d') }}"
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                   title="Tanggal mulai">
        </label>

        <label class="block">
            <span class="block text-xs font-medium text-gray-700">Tanggal selesai</span>
            <input type="date" name="ended_at" value="{{ $exp?->ended_at?->format('Y-m-d') }}"
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                   title="Tanggal selesai (kosongkan jika masih bekerja)">
        </label>
    </div>

    <label class="block">
        <span class="block text-xs font-medium text-gray-700">Deskripsi singkat</span>
        <textarea name="description" rows="3" maxlength="500" placeholder="Ceritakan tugas singkat Anda (opsional)"
                  class="mt-1 w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ $exp?->description }}</textarea>
    </label>
</div>

