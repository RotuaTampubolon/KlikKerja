{{-- Kategori pekerjaan bergambar. Butuh $categories. --}}
<section>
    <h2 class="text-2xl font-bold">Kategori pekerjaan</h2>
    <ul class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('job-postings.public.index', ['category' => $category->id]) }}" class="flex h-full items-center gap-3 rounded-card border border-line bg-surface p-3 text-base font-bold leading-5 transition-colors hover:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand max-sm:flex-col max-sm:text-center">
                    <x-category-cover :category="$category" class="size-16 rounded-control" />
                    {{ $category->name }}
                </a>
            </li>
        @endforeach
    </ul>
</section>
