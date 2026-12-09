<?php

namespace App\Services;

use App\Submission;
use App\SubmissionSopHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SopOkhWorkflowService
{
    public function start(Submission $submission, $sopCode, $actorUserId = null, $notes = null)
    {
        $sops = config('sop_okh.sops', []);

        if (!array_key_exists($sopCode, $sops)) {
            throw ValidationException::withMessages([
                'sop_code' => 'Definisi SOP tidak ditemukan.',
            ]);
        }

        if (!empty($submission->sop_code)) {
            throw ValidationException::withMessages([
                'sop_code' => 'Pengajuan sudah memiliki SOP.',
            ]);
        }

        return DB::transaction(function () use ($submission, $sopCode, $actorUserId, $notes) {
            $submission->sop_code = $sopCode;
            $submission->sop_current_step = 1;
            $submission->save();

            SubmissionSopHistory::create([
                'submission_id' => $submission->id,
                'sop_code' => $sopCode,
                'step_number' => 1,
                'action' => 'dimulai',
                'actor_user_id' => $actorUserId,
                'notes' => $notes,
                'created_at' => now(),
            ]);

            return $submission->fresh();
        });
    }

    public function recordStep(
        Submission $submission,
        $stepNumber,
        $decision = null,
        $actorUserId = null,
        $notes = null
    ) {
        $sopCode = $submission->sop_code;
        $sops = config('sop_okh.sops', []);

        if (empty($sopCode) || !array_key_exists($sopCode, $sops)) {
            throw ValidationException::withMessages([
                'sop_code' => 'Pengajuan belum terhubung dengan definisi SOP yang valid.',
            ]);
        }

        if ((int) $submission->sop_current_step !== (int) $stepNumber) {
            throw ValidationException::withMessages([
                'step_number' => 'Tahapan yang dikirim bukan tahapan aktif pengajuan.',
            ]);
        }

        $step = $this->findStep($sops[$sopCode], $stepNumber);
        $nextStep = $this->resolveNextStep($step, $decision, count($sops[$sopCode]['steps']));

        return DB::transaction(function () use (
            $submission,
            $sopCode,
            $stepNumber,
            $decision,
            $actorUserId,
            $notes,
            $nextStep
        ) {
            SubmissionSopHistory::create([
                'submission_id' => $submission->id,
                'sop_code' => $sopCode,
                'step_number' => $stepNumber,
                'action' => $decision === null ? 'diselesaikan' : 'keputusan',
                'decision' => $decision,
                'actor_user_id' => $actorUserId,
                'notes' => $notes,
                'created_at' => now(),
            ]);

            $submission->sop_current_step = $nextStep;
            $submission->save();

            return $submission->fresh();
        });
    }

    public function resolveNextStep(array $step, $decision = null, $totalSteps = null)
    {
        if (isset($step['decision'])) {
            if ($decision === null || !array_key_exists($decision, $step['decision'])) {
                throw ValidationException::withMessages([
                    'decision' => 'Keputusan wajib dipilih sesuai cabang pada SOP.',
                ]);
            }

            return $step['decision'][$decision]['next_step'];
        }

        if ($decision !== null) {
            throw ValidationException::withMessages([
                'decision' => 'Tahapan ini tidak memiliki pilihan keputusan.',
            ]);
        }

        if ($totalSteps !== null && (int) $step['number'] >= (int) $totalSteps) {
            return null;
        }

        return isset($step['number']) ? $step['number'] + 1 : null;
    }

    protected function findStep(array $sop, $stepNumber)
    {
        foreach ($sop['steps'] as $step) {
            if ((int) $step['number'] === (int) $stepNumber) {
                return $step;
            }
        }

        throw ValidationException::withMessages([
            'step_number' => 'Tahapan tidak ditemukan pada definisi SOP.',
        ]);
    }
}
