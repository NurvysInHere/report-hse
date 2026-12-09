<?php

namespace App\Support;

use App\Models\User;
use Carbon\Carbon;

/**
 * Data blok validasi (identitas + ruang tanda tangan) untuk dokumen export.
 * Dipakai bersama oleh export PDF dan Excel agar isinya selalu sama.
 */
class ExportSignature
{
    public static function make(?User $user, int $reportCount, ?Carbon $exportedAt = null): array
    {
        $exportedAt ??= now();

        $roleLabel = match ($user?->role) {
            'staff_executive' => 'Staff Executive',
            'staff' => 'Staff',
            default => '-',
        };

        // Kode dokumen: ringkasan dari pengekspor + waktu + jumlah laporan.
        $code = strtoupper(substr(hash_hmac(
            'sha256',
            implode('|', [$user?->id, $user?->nip, $exportedAt->format('YmdHis'), $reportCount]),
            (string) config('app.key')
        ), 0, 10));

        return [
            'title' => 'Divalidasi oleh,',
            'name' => $user?->name ?? '-',
            'nip' => $user?->nip ?? '-',
            'role' => $roleLabel,
            'exported_at' => $exportedAt->format('d/m/Y H:i'),
            'code' => 'HSE-' . $exportedAt->format('Ymd') . '-' . $code,
        ];
    }
}
