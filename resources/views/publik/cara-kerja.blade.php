{{-- Penjelasan cara kerja platform, mengikuti alur pengguna di PRD (bagian 8). --}}
@extends('layouts.publik')

@section('judul', 'Cara Kerja')

@section('konten')
    {{-- Header halaman: latar putih --}}
    <section class="bg-white border-b border-gray-200">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
            <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
                <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
                <span class="mx-1.5">/</span>
                <span class="font-medium text-gray-900">Cara Kerja</span>
            </nav>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold text-gray-900">Cara kerja KlikKerja</h1>
            <p class="mt-2 max-w-2xl text-sm sm:text-base text-gray-600">
                Dua peran, satu alur yang sederhana. Komunikasi lanjutan dilakukan lewat WhatsApp setelah lamaran diterima.
            </p>
        </div>
    </section>

    {{-- Alur langkah dengan tab switcher: latar abu-abu muda --}}
    <section class="bg-gray-50 py-10 sm:py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="inline-flex rounded-xl bg-gray-200/80 p-1" role="tablist" aria-label="Pilih alur peran">
                <button type="button" role="tab" aria-selected="true" data-role-tab="seeker"
                        class="role-tab rounded-lg bg-white px-4 py-2 text-sm font-medium text-gray-900 shadow-sm transition">
                    Untuk Pencari Kerja
                </button>
                <button type="button" role="tab" aria-selected="false" data-role-tab="employer"
                        class="role-tab rounded-lg px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition">
                    Untuk Pemberi Kerja
                </button>
            </div>

            {{-- Panel Pencari Kerja --}}
            <div id="panel-seeker" class="mt-6 rounded-xl bg-white p-6 sm:p-8 shadow">
                <h2 class="text-lg font-semibold text-gray-900">Alur untuk Pencari Kerja</h2>
                <div class="relative mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">1</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Masuk &amp; Pilih Peran</h3>
                        <p class="mt-1 text-sm text-gray-600">Masuk dengan akun Google, lalu pilih peran <strong>Pencari Kerja</strong>.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">2</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Lengkapi Profil</h3>
                        <p class="mt-1 text-sm text-gray-600">Lengkapi profil singkat dan pengalaman kerja Anda.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">3</span>
                            <span class="hidden lg:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">OTP WhatsApp &amp; KTP</h3>
                        <p class="mt-1 text-sm text-gray-600">Verifikasi nomor WhatsApp dengan kode OTP, lalu unggah foto KTP dan selfie memegang KTP.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">4</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Pemeriksaan Admin</h3>
                        <p class="mt-1 text-sm text-gray-600">Admin memeriksa dokumen Anda. Anda akan diberi tahu hasilnya.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">5</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Cari &amp; Lamar</h3>
                        <p class="mt-1 text-sm text-gray-600">Setelah terverifikasi, cari lowongan yang cocok dan kirim lamaran.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">6</span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Hubungi via WhatsApp</h3>
                        <p class="mt-1 text-sm text-gray-600">Jika lamaran diterima, nomor WhatsApp dan alamat kerja terbuka agar Anda bisa menghubungi pemberi kerja.</p>
                    </div>
                </div>
            </div>

            {{-- Panel Pemberi Kerja --}}
            <div id="panel-employer" class="mt-6 hidden rounded-xl bg-white p-6 sm:p-8 shadow">
                <h2 class="text-lg font-semibold text-gray-900">Alur untuk Pemberi Kerja</h2>
                <div class="relative mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">1</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Masuk &amp; Pilih Peran</h3>
                        <p class="mt-1 text-sm text-gray-600">Masuk dengan akun Google, lalu pilih peran <strong>Pemberi Kerja</strong> (perorangan atau usaha).</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">2</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Verifikasi Identitas</h3>
                        <p class="mt-1 text-sm text-gray-600">Verifikasi nomor WhatsApp (OTP) dan identitas penanggung jawab akun (KTP + selfie), diperiksa Admin.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">3</span>
                            <span class="hidden lg:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Pasang Lowongan</h3>
                        <p class="mt-1 text-sm text-gray-600">Setelah terverifikasi, pasang lowongan lengkap dengan upah dan jadwal kerja.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">4</span>
                            <span class="hidden sm:block flex-1 border-t-2 border-dashed border-blue-200"></span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Tinjau Pelamar</h3>
                        <p class="mt-1 text-sm text-gray-600">Lihat daftar pelamar yang masuk, lalu terima atau tolak sesuai kebutuhan.</p>
                    </div>

                    <div class="flex flex-col items-start">
                        <div class="flex items-center gap-2 w-full">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">5</span>
                        </div>
                        <h3 class="mt-3 font-semibold text-gray-900 text-sm">Hubungi via WhatsApp</h3>
                        <p class="mt-1 text-sm text-gray-600">Jika diterima, kontak kedua pihak terbuka dan Anda bisa menghubungi pelamar lewat WhatsApp.</p>
                    </div>
                </div>
            </div>

            {{-- Kotak info netral --}}
            <div class="mt-6 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm text-gray-700">
                <svg class="h-5 w-5 shrink-0 text-blue-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                </svg>
                <div>
                    <p class="font-semibold text-gray-900">Akses pencarian lowongan</p>
                    <p class="mt-0.5">Pencarian lowongan hanya tersedia setelah Anda masuk dan akun Anda terverifikasi.</p>
                </div>
            </div>

            {{-- Edukasi keselamatan (PRD 7.5): wajib ditampilkan kepada pengguna --}}
            <div class="mt-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-6">
                <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
                <div>
                    <h2 class="text-base font-semibold text-amber-900">Tetap waspada</h2>
                    <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-amber-900">
                        <li>Jangan membayar biaya apa pun untuk mendapatkan pekerjaan. Pencari kerja tidak dikenakan biaya di KlikKerja.</li>
                        <li>Beri tahu keluarga atau orang tepercaya mengenai lokasi dan jadwal kerja Anda.</li>
                        <li>Laporkan lowongan atau profil yang mencurigakan.</li>
                        <li>Lowongan yang melibatkan pekerja anak, eksploitasi, atau pekerjaan berbahaya tanpa perlindungan dilarang.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Penutup --}}
    <section class="bg-blue-950 text-white">
        <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 text-center">
            <h2 class="text-xl sm:text-2xl font-bold">Sudah paham alurnya?</h2>
            <p class="mt-2 text-sm text-blue-100">Masuk dengan Google dan mulai proses verifikasi akun Anda.</p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('login') }}"
                   class="rounded-lg bg-blue-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-blue-400 transition-colors">
                    Masuk dengan Google
                </a>
                <a href="{{ route('beranda') }}"
                   class="rounded-lg border border-white/40 px-6 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('.role-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-role-tab');
                document.querySelectorAll('.role-tab').forEach(function (btn) {
                    var active = btn.getAttribute('data-role-tab') === target;
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                    btn.classList.toggle('bg-white', active);
                    btn.classList.toggle('shadow-sm', active);
                    btn.classList.toggle('text-gray-900', active);
                    btn.classList.toggle('text-gray-600', !active);
                });
                document.getElementById('panel-seeker').classList.toggle('hidden', target !== 'seeker');
                document.getElementById('panel-employer').classList.toggle('hidden', target !== 'employer');
            });
        });
    </script>
@endsection