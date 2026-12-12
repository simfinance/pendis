<?php

namespace App\Services;

use App\Submission;
use App\User;
use Illuminate\Support\Facades\DB;

class SopWorkflowAuthorization
{
    /**
     * Pastikan user berhak menjalankan langkah SOP yang sedang aktif.
     *
     * Kewenangan mengikuti role aplikasi, bukan ID akun tertentu.
     * Superadmin tetap harus memiliki role yang disyaratkan oleh langkah.
     */
    public function authorizeCurrentStep(Submission $submission, User $user)
    {
        abort_unless(
            !empty($submission->sop_code)
            && (int) $submission->sop_step > 0
            && (int) $submission->sop_required_role_id > 0,
            403
        );

        abort_unless((int) $user->is_active === 1, 403);

        abort_unless(
            (int) $user->role_id === (int) $submission->sop_required_role_id,
            403
        );

        abort_unless(
            DB::table('menu_group')
                ->where('id', $submission->sop_required_role_id)
                ->exists(),
            403
        );

        if ((int) $user->role_id !== 1) {
            abort_unless(
                !empty($user->id_divisi)
                && (int) $user->id_divisi === (int) $submission->id_divisi_tujuan,
                403
            );
        }
    }
}
