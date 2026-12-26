{{-- Kategori pekerjaan bergambar. Butuh $categories. --}}
<section>
    <h2 class="text-3xl font-semibold tracking-tight">Cari menurut jenis pekerjaan</h2>
    <ul class="mt-6 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('job-postings.public.index', ['category' => $category->id]) }}" class="group block h-full overflow-hidden rounded-card bg-surface shadow-soft transition-shadow hover:shadow-lift focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    <x-category-cover :category="$category" class="aspect-[2/1] w-full" />
                    <span class="block px-4 py-3 font-display text-lg font-semibold leading-6 decoration-1 underline-offset-4 group-hover:underline sm:text-xl">{{ $category->name }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</section>
