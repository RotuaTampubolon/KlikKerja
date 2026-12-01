<?php

namespace App\Enums;

enum NotificationType: string
{
    case NewApplication = 'new_application';             // Lamaran baru
    case ApplicationSeen = 'application_seen';           // Status jadi Dilihat
    case ApplicationAccepted = 'application_accepted';   // Lamaran diterima
    case ApplicationRejected = 'application_rejected';   // Lamaran ditolak
    case VerificationResult = 'verification_result';     // Hasil verifikasi
    case Sanction = 'sanction';                          // Peringatan atau sanksi
    case Moderation = 'moderation';                      // Tindakan moderasi
}