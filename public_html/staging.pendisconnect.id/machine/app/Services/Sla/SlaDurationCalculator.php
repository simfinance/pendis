<?php

namespace App\Services\Sla;

use Carbon\Carbon;
use RuntimeException;

class SlaDurationCalculator
{
    /**
     * SLA master saat ini sudah dinormalisasi ke MENIT
     * melalui master_sop_step.waktu_menit.
     *
     * Tidak ada asumsi:
     * - working day
     * - weekend
     * - holiday
     * - business hour
     *
     * Durasi dihitung sebagai elapsed time.
     */
    public function calculateDueAt(
        Carbon $startedAt,
        int $durationValue,
        string $durationUnit
    ): Carbon {
        if ($durationValue < 1) {
            throw new RuntimeException(
                'Durasi SLA harus lebih besar dari 0.'
            );
        }

        if ($durationUnit !== 'MINUTE') {
            throw new RuntimeException(
                'Unit SLA saat ini harus MINUTE.'
            );
        }

        return $startedAt->copy()->addMinutes(
            $durationValue
        );
    }
}