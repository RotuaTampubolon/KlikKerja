{{-- Sisi bergambar di halaman masuk dan daftar. Hanya tampil di layar lebar. --}}
<aside class="hidden bg-brand-strong p-12 text-surface lg:flex lg:flex-col lg:justify-center" aria-hidden="true">
    <div class="mx-auto w-full max-w-lg">
        <div class="grid grid-cols-2 gap-4">
            @foreach (['jasa-rumah-tangga', 'transportasi', 'pertanian', 'kuliner'] as $slug)
                <x-category-cover :category="new \App\Models\Category(['slug' => $slug])" class="aspect-[4/3] w-full rounded-card" />
            @endforeach
        </div>
        <p class="mt-8 font-display text-4xl font-semibold leading-tight">Upah, jadwal, dan pemberi kerjanya jelas sebelum Anda melamar.</p>
    </div>
</aside>
