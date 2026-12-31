<?php

namespace App\Http\Controllers\Verification;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\WhatsAppNumberRequest;
use App\Models\Verification;
use App\Services\WhatsAppNumberService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// Halaman verifikasi identitas: isi nomor WhatsApp, lalu unggah dokumen.
class VerificationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        // Yang sudah terverifikasi tidak punya urusan di sini.
        if ($user->verification_status === VerificationStatus::Verified) {
            return redirect('/');
        }

        // Nomor yang salah ketik bisa diisi ulang. Kalau isiannya ditolak, formulirnya tetap tampil.
        $isiUlangNomor = $request->boolean('ganti') || $request->session()->get('errors')?->has('nomor');

        return view('verifikasi.show', [
            // Dokumen sudah dikirim dan menunggu Admin: formulir tidak ditampilkan.
            'sedangDiperiksa' => $user->verification_status === VerificationStatus::Pending,
            'nomorTersimpan' => $isiUlangNomor ? null : $user->pending_whatsapp_number,
            // Alasan penolakan terakhir, hanya jika akun sedang berstatus Ditolak (supaya pengguna tahu apa yang harus diperbaiki).
            'alasanPenolakan' => $user->verification_status === VerificationStatus::Rejected
                ? Verification::query()
                    ->where('user_id', $user->id)
                    ->where('status', VerificationStatus::Rejected->value)
                    ->orderByDesc('id')
                    ->value('rejected_reason')
                : null,
        ]);
    }

    // POST /verifikasi/nomor : menyimpan nomor, lalu halaman menampilkan unggah dokumen.
    public function simpanNomor(WhatsAppNumberRequest $request, WhatsAppNumberService $layanan): RedirectResponse
    {
        $user = $request->user();
        $nomor = $layanan->yangBolehDipakai($user, $request->validated('nomor'));

        if ($nomor === null) {
            return redirect()->route('verifikasi.show')
                ->withInput()
                ->withErrors(['nomor' => WhatsAppNumberService::PESAN_DITOLAK]);
        }

        $user->forceFill(['pending_whatsapp_number' => $nomor])->save();

        return redirect()->route('verifikasi.show')->with('status', 'Nomor WhatsApp tersimpan.');
    }
}
