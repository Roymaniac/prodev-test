<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewDecisionTest extends TestCase
{
    use RefreshDatabase;

    private function makeApplication(string $status = 'new'): Application
    {
        return Position::create(['title' => 'Backend Engineer'])
            ->applications()
            ->create(['applicant_name' => 'Ada Okafor', 'status' => $status]);
    }

    public function test_a_valid_decision_is_saved_and_persists(): void
    {
        $application = $this->makeApplication();

        $this->patchJson("/api/applications/{$application->id}/status", ['status' => 'shortlisted'])
            ->assertOk()
            ->assertJsonPath('data.status', 'shortlisted');

        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'shortlisted']);

        // A separate read, as after a page refresh.
        $this->getJson("/api/positions/{$application->position_id}/applications?status=shortlisted")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $application->id);
    }

    public function test_an_invalid_decision_is_rejected_and_the_record_is_unchanged(): void
    {
        // A value that is not a decision.
        $new = $this->makeApplication();

        $this->patchJson("/api/applications/{$new->id}/status", ['status' => 'hired'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');

        $this->assertDatabaseHas('applications', ['id' => $new->id, 'status' => 'new']);

        // A real decision value, but the application was already decided.
        $decided = $this->makeApplication('declined');

        $this->patchJson("/api/applications/{$decided->id}/status", ['status' => 'shortlisted'])
            ->assertConflict();

        $this->assertDatabaseHas('applications', ['id' => $decided->id, 'status' => 'declined']);
    }
}
