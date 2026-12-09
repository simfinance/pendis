<?php

namespace Tests\Unit;

use App\Services\SopOkhWorkflowService;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SopOkhDefinitionTest extends TestCase
{
    public function test_all_sop_definitions_have_sequential_steps()
    {
        $sops = config('sop_okh.sops');

        $this->assertCount(6, $sops);

        foreach ($sops as $sop) {
            $steps = $sop['steps'];

            $this->assertNotEmpty($steps);

            foreach ($steps as $index => $step) {
                $this->assertSame($index + 1, $step['number']);

                if (!isset($step['decision'])) {
                    continue;
                }

                foreach ($step['decision'] as $branch) {
                    $this->assertArrayHasKey(
                        $branch['next_step'] - 1,
                        $steps
                    );

                    $this->assertSame(
                        $branch['next_step'],
                        $steps[$branch['next_step'] - 1]['number']
                    );
                }
            }
        }
    }

    public function test_sop_step_counts_match_the_uploaded_documents()
    {
        $sops = config('sop_okh.sops');

        $expectedCounts = [
            'mutasi-pustakawan' => 12,
            'mutasi-penerjemah' => 12,
            'telaah-sk-dirjen' => 11,
            'telaah-mou-pks' => 9,
            'pengusulan-ortaker-ptkin' => 8,
            'pelaksanaan-skm' => 11,
        ];

        foreach ($expectedCounts as $key => $expectedCount) {
            $this->assertCount($expectedCount, $sops[$key]['steps']);
        }
    }

    public function test_sop_decision_branches_resolve_to_the_documented_next_step()
    {
        $service = new SopOkhWorkflowService();
        $sops = config('sop_okh.sops');

        foreach ($sops as $sop) {
            foreach ($sop['steps'] as $step) {
                if (!isset($step['decision'])) {
                    continue;
                }

                foreach ($step['decision'] as $decisionKey => $branch) {
                    $this->assertSame(
                        $branch['next_step'],
                        $service->resolveNextStep(
                            $step,
                            $decisionKey,
                            count($sop['steps'])
                        )
                    );
                }
            }
        }
    }

    public function test_last_step_finishes_the_sop_without_creating_an_extra_step()
    {
        $service = new SopOkhWorkflowService();
        $sops = config('sop_okh.sops');

        foreach ($sops as $sop) {
            $steps = $sop['steps'];
            $lastStep = end($steps);

            $this->assertNull(
                $service->resolveNextStep(
                    $lastStep,
                    null,
                    count($sop['steps'])
                )
            );
        }
    }

    public function test_decision_is_required_for_a_branching_step()
    {
        $service = new SopOkhWorkflowService();
        $step = [
            'number' => 1,
            'decision' => [
                'yes' => [
                    'next_step' => 2,
                ],
            ],
        ];

        $this->expectException(ValidationException::class);

        $service->resolveNextStep($step, null, 2);
    }
}
