<?php

namespace App\Services;

class SubmissionWorkflowService
{
    protected WorkflowEngine $workflowEngine;

    public function __construct(
        WorkflowEngine $workflowEngine
    ) {
        $this->workflowEngine = $workflowEngine;
    }

    /**
     * Complete step NORMAL / FINAL_SAH / SELESAI.
     */
    public function completeAssignment(
        int $assignmentId,
        int $userId,
        ?string $catatan = null
    ) {
        return $this->workflowEngine
            ->completeAssignment(
                $assignmentId,
                $userId,
                $catatan
            );
    }

    /**
     * Proses GATE_VERIFIKASI / GATE_PERSETUJUAN.
     *
     * APPROVE
     * RETURN
     */
    public function decideGate(
        int $assignmentId,
        int $userId,
        string $decision,
        ?string $catatan = null
    ) {
        return $this->workflowEngine
            ->decideGate(
                $assignmentId,
                $userId,
                $decision,
                $catatan
            );
    }
}