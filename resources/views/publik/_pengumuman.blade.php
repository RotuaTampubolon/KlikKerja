{{-- Banner yang diterbitkan Admin lewat menu Konten. --}}
@foreach ($banners as $banner)
    <div class="flex items-start gap-3 rounded-card bg-info-soft p-4 text-info">
        <x-icon name="megaphone" class="mt-0.5" />
        <div class="min-w-0">
            <p class="font-bold">{{ $banner->title }}</p>
            <p class="mt-1 whitespace-pre-line text-base leading-6">{{ $banner->body }}</p>
        </div>
    </div>
@endforeach
