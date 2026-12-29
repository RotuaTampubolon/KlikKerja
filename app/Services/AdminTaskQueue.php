<?php

namespace App\Services;

use App\Enums\AdminTaskStatus;
use App\Enums\AdminTaskType;
use App\Models\Admin;
use App\Models\AdminTask;
use App\Models\User;

// Pintu tunggal untuk memasukkan pekerjaan ke antrean Admin. Dipakai modul verifikasi, laporan, dan tiket:
//   AdminTaskQueue::push(AdminTaskType::Report, 'report', $laporan->id);
class AdminTaskQueue
{
    // $type boleh berupa enum atau teksnya ('verification'/'report'/'ticket'). Teks yang salah ketik
    // langsung ditolak (ValueError), tidak diam-diam masuk ke antrean.
    public static function push(AdminTaskType|string $type, string $refType, int $refId): AdminTask
    {
        $type = $type instanceof AdminTaskType ? $type : AdminTaskType::from($type);

        // Jangan menumpuk: kalau pekerjaan yang sama masih belum selesai, pakai yang sudah ada.
        $sudahAda = AdminTask::query()
            ->where('type', $type->value)
            ->where('ref_type', $refType)
            ->where('ref_id', $refId)
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->first();

        if ($sudahAda !== null) {
            return $sudahAda;
        }

        $task = new AdminTask(['type' => $type, 'ref_type' => $refType, 'ref_id' => $refId]);
        $task->save(); // status otomatis 'open'

        return $task;
    }

    /**
     * Jumlah pekerjaan yang belum selesai per jenis, untuk penanda di menu Admin.
     *
     * @return array<string, int> mis. ['verification' => 2, 'ticket' => 1, 'deletion' => 1]
     */
    public static function openCounts(): array
    {
        $jumlah = AdminTask::query()
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->selectRaw('type, count(*) as jumlah')
            ->groupBy('type')
            ->toBase()
            ->pluck('jumlah', 'type')
            ->map(fn ($jumlah) => (int) $jumlah)
            ->all();

        // Permintaan hapus akun dicatat di tabel users, bukan di antrean.
        $hapusAkun = User::whereNotNull('deletion_requested_at')->count();

        return $hapusAkun > 0 ? [...$jumlah, 'deletion' => $hapusAkun] : $jumlah;
    }

    // Menandai pekerjaan selesai supaya tidak lagi terhitung di dashboard.
    // Aman dipanggil walau pekerjaannya tidak ada atau sudah selesai.
    public static function complete(AdminTaskType $type, string $refType, int $refId, Admin $admin, string $result): void
    {
        AdminTask::query()
            ->where('type', $type->value)
            ->where('ref_type', $refType)
            ->where('ref_id', $refId)
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->update([
                'status' => AdminTaskStatus::Done->value,
                'handled_by' => $admin->id,
                'handling_result' => $result,
                'handled_at' => now(),
            ]);
    }
}
