<?php

namespace App\\Http\\Controllers;

use App\\Services\\SopOkhWorkflowService;
use App\\Submission;
use App\\SubmissionSopHistory;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\ValidationException;

class SopOkhController extends Controller
{
    protected $workflowService;

    public function __construct(SopOkhWorkflowService $workflowService)
    {
        $this->middleware('auth');
        $this->workflowService = $workflowService;
    }

    public function index()
    {
        $sops = config('sop_okh.sops', []);

        $data = [];

        foreach ($sops as $code => $sop) {
            $data[] = [
                'code' => $code,
                'unit' => $sop['unit'],
                'title' => $sop['title'],
                'number' => $sop['number'],
                'created_at' => $sop['created_at'],
                'total_steps' => count($sop['steps']),
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function show($code)
    {
        $sops = config('sop_okh.sops', []);

        if (!array_key_exists($code, $sops)) {
            abort(404);
        }

        return response()->json([
            'status' => 'success',
            'data' => array_merge(
                ['code' => $code],
                $sops[$code]
            ),
        ]);
    }

    public function page($id)
    {
        $submission = Submission::findOrFail($id);

        return view('contents.workflow.sop-okh', [
            'title' => 'Proses SOP OKH',
            'submission' => $submission,
        ]);
    }

    public function detailSubmission($id)
    {
        $submission = Submission::findOrFail($id);
        $sops = config('sop_okh.sops', []);
        $sop = null;
        $currentStep = null;
        $histories = collect();

        if (!empty($submission->sop_code) && array_key_exists($submission->sop_code, $sops)) {
            $sop = array_merge(
                ['code' => $submission->sop_code],
                $sops[$submission->sop_code]
            );

            foreach ($sop['steps'] as $step) {
                if ((int) $step['number'] === (int) $submission->sop_current_step) {
                    $currentStep = $step;
                    break;
                }
            }

            $histories = SubmissionSopHistory::where('submission_id', $submission->id)
                ->orderBy('id')
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'submission_id' => $submission->id,
                'submission_code' => $submission->code,
                'sop_code' => $submission->sop_code,
                'sop' => $sop,
                'current_step' => $currentStep,
                'is_completed' => !empty($submission->sop_code)
                    && $submission->sop_current_step === null,
                'histories' => $histories,
            ],
        ]);
    }

    public function start(Request $request, $id)
    {
        $validated = $request->validate([
            'sop_code' => 'required|string|max:100',
            'notes' => 'nullable|string|max:5000',
        ]);

        $submission = Submission::findOrFail($id);

        $submission = $this->workflowService->start(
            $submission,
            $validated['sop_code'],
            $request->user()->id,
            isset($validated['notes']) ? $validated['notes'] : null
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Alur SOP berhasil dimulai.',
            'data' => [
                'submission_id' => $submission->id,
                'sop_code' => $submission->sop_code,
                'current_step' => $submission->sop_current_step,
            ],
        ], 201);
    }

    public function submitStep(Request $request, $id)
    {
        $validated = $request->validate([
            'decision' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:5000',
        ]);

        $submission = Submission::findOrFail($id);

        if (empty($submission->sop_code) || $submission->sop_current_step === null) {
            throw ValidationException::withMessages([
                'submission' => 'Pengajuan belum memulai SOP atau seluruh tahap SOP telah selesai.',
            ]);
        }

        $submission = $this->workflowService->recordStep(
            $submission,
            $submission->sop_current_step,
            isset($validated['decision']) ? $validated['decision'] : null,
            $request->user()->id,
            isset($validated['notes']) ? $validated['notes'] : null
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Tahapan SOP berhasil dicatat.',
            'data' => [
                'submission_id' => $submission->id,
                'sop_code' => $submission->sop_code,
                'current_step' => $submission->sop_current_step,
                'is_completed' => $submission->sop_current_step === null,
            ],
        ]);
    }
}
