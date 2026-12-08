<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class ActorRoleResolver
{
    /**
     * Mendapatkan actor/role SOP dari submission step.
     *
     * Sumber kebenaran:
     * master_sop_step.role
     *
     * Bukan users.role_id.
     */
    public function getSopActorBySubmissionStep(
        int $submissionStepId
    ): string {
        $step = DB::table('submission_step')
            ->join(
                'master_sop_step',
                'master_sop_step.id',
                '=',
                'submission_step.master_sop_step_id'
            )
            ->where('submission_step.id', $submissionStepId)
            ->whereNull('master_sop_step.deleted_at')
            ->select([
                'master_sop_step.role',
            ])
            ->first();

        if (!$step) {
            throw new RuntimeException(
                'Submission step atau master SOP step tidak ditemukan.'
            );
        }

        if (empty($step->role)) {
            throw new RuntimeException(
                'Role/aktor SOP pada master SOP step belum didefinisikan.'
            );
        }

        return trim($step->role);
    }

    /**
     * Mendapatkan role aplikasi dari user.
     *
     * Sumber:
     * users.role_id -> menu_group.id
     *
     * Ini TIDAK sama dengan actor SOP.
     */
    public function getApplicationRoleByUser(
        int $userId
    ): ?string {
        $user = DB::table('users')
            ->leftJoin(
                'menu_group',
                'menu_group.id',
                '=',
                'users.role_id'
            )
            ->where('users.id', $userId)
            ->select([
                'users.id',
                'users.role_id',
                'menu_group.nama as role_name',
            ])
            ->first();

        if (!$user) {
            throw new RuntimeException(
                'User tidak ditemukan.'
            );
        }

        return $user->role_name;
    }

    /**
     * Mendapatkan unit user.
     *
     * Sumber:
     * users.unit_id
     */
    public function getUserUnitId(
        int $userId
    ): int {
        $user = DB::table('users')
            ->where('id', $userId)
            ->first([
                'id',
                'unit_id',
                'is_active',
            ]);

        if (!$user) {
            throw new RuntimeException(
                'User tidak ditemukan.'
            );
        }

        return (int) $user->unit_id;
    }

    /**
     * Mendapatkan seluruh identitas assignment target.
     */
    public function getUserIdentity(
        int $userId
    ): object {
        $user = DB::table('users')
            ->leftJoin(
                'menu_group',
                'menu_group.id',
                '=',
                'users.role_id'
            )
            ->where('users.id', $userId)
            ->select([
                'users.id',
                'users.nama',
                'users.email',
                'users.role_id',
                'users.unit_id',
                'users.is_active',
                'menu_group.nama as role_name',
            ])
            ->first();

        if (!$user) {
            throw new RuntimeException(
                'User tidak ditemukan.'
            );
        }

        return $user;
    }

    /**
     * Validasi dasar user tujuan assignment.
     *
     * Belum melakukan mapping actor SOP -> application role,
     * karena mapping tersebut harus berasal dari konfigurasi
     * yang secara eksplisit ditetapkan sistem.
     */
    public function validateAssignableUser(
        int $userId
    ): object {
        $user = $this->getUserIdentity($userId);

        if ((int) $user->is_active !== 1) {
            throw new RuntimeException(
                'User tujuan assignment tidak aktif.'
            );
        }

        if (!$user->role_id) {
            throw new RuntimeException(
                'User tujuan assignment belum memiliki role aplikasi.'
            );
        }

        if (!$user->unit_id) {
            throw new RuntimeException(
                'User tujuan assignment belum memiliki unit kerja.'
            );
        }

        if (empty($user->role_name)) {
            throw new RuntimeException(
                'Role aplikasi user tujuan tidak ditemukan.'
            );
        }

        return $user;
    }

    /**
     * Resolver mapping actor SOP -> application role.
     *
     * SENGAJA belum mengembalikan mapping hard-coded.
     *
     * Contoh yang TIDAK boleh dilakukan:
     *
     * Sekretaris Ditjen -> Pimpinan
     * Ketua Tim         -> Reviewer Unit Teknis
     * dst.
     *
     * Mapping harus memiliki sumber konfigurasi yang eksplisit.
     */
    public function resolveApplicationRole(
        string $sopActor
    ): string {
        throw new RuntimeException(
            'Mapping actor SOP ke role aplikasi belum dikonfigurasi: '
            . $sopActor
        );
    }

    /**
     * Validasi apakah user memenuhi role aplikasi
     * yang dibutuhkan oleh actor SOP.
     *
     * Method ini baru dapat digunakan setelah mapping
     * actor SOP -> application role tersedia.
     */
    public function validateActorEligibility(
        string $sopActor,
        int $userId
    ): object {
        $user = $this->validateAssignableUser($userId);

        $requiredApplicationRole =
            $this->resolveApplicationRole($sopActor);

        if (
            mb_strtolower(trim($user->role_name))
            !== mb_strtolower(trim($requiredApplicationRole))
        ) {
            throw new RuntimeException(
                'Role aplikasi user tidak sesuai dengan actor SOP.'
            );
        }

        return $user;
    }
}