<x-admin-layout title="Antrean Verifikasi">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Antrean Verifikasi</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Antrean Verifikasi</h1>
                <p class="mt-1 text-sm text-gray-600">Periksa dokumen KTP dan selfie pengajuan verifikasi pengguna.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Kembali ke dashboard
            </a>
        </div>

        {{-- Tab filter. $tab = kode => label, $jumlah = kode => banyaknya. --}}
        <nav class="mt-5 inline-flex flex-wrap gap-1 rounded-xl bg-gray-100 p-1" aria-label="Filter status">
            @foreach ($tab as $kode => $label)
                <a href="{{ route('admin.verifikasi.index', ['status' => $kode]) }}"
                   class="rounded-lg px-3.5 py-1.5 text-xs sm:text-sm font-medium transition {{ $filter === $kode ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    {{ $label }} ({{ $jumlah[$kode] }})
                </a>
            @endforeach
        </nav>

        @if ($pengajuan->isEmpty())
            {{-- Keadaan kosong: pesan ramah, bukan tabel kosong --}}
            <div class="mt-6 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-10 text-center text-sm text-gray-500">
                Tidak ada pengajuan pada kategori ini.
            </div>
        @else
            {{-- overflow-x-auto: tabel boleh digeser ke samping di layar sempit, tidak merusak tata letak --}}
            <div class="mt-5 overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">Pengguna</th>
                            <th class="px-4 py-3 font-medium">Peran</th>
                            <th class="px-4 py-3 font-medium">Nomor WhatsApp</th>
                            <th class="px-4 py-3 font-medium">Dikirim</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($pengajuan as $p)
                            <tr class="hover:bg-gray-50 transition-colors">
                                {{-- {{ }} otomatis meng-escape HTML, jadi nama yang berisi <script> tampil sebagai teks --}}
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $p->user->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $p->user->role?->value === 'employer' ? 'Pemberi Kerja' : 'Pencari Kerja' }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $p->phone_number }}</td>
                                {{-- diffForHumans() = "2 jam yang lalu"; title berisi waktu lengkap saat kursor diarahkan --}}
                                <td class="px-4 py-3 text-gray-600" title="{{ $p->submitted_at->format('d/m/Y H:i') }}">{{ $p->submitted_at->diffForHumans() }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        // Teks dan warna lencana status.
                                        $lencana = [
                                            'pending' => ['Menunggu', 'bg-amber-100 text-amber-800'],
                                            'verified' => ['Disetujui', 'bg-emerald-100 text-emerald-800'],
                                            'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
                                        ][$p->status->value];
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $lencana[1] }}">{{ $lencana[0] }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.verifikasi.show', $p) }}"
                                       class="inline-flex rounded-lg bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700 transition-colors">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tautan halaman 1, 2, 3, ... Parameter ?status= ikut terbawa berkat withQueryString() di controller --}}
            <div class="mt-5">{{ $pengajuan->links() }}</div>
        @endif
    </section>
</x-admin-layout>