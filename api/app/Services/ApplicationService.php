<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Position;
use Illuminate\Database\Eloquent\Collection;

class ApplicationService
{
    public function __construct() {}

    public function getApplications(
        Position $position,
        ?ApplicationStatus $status = null
    ): Collection {

        return Application::query()
            ->forPosition($position)
            ->withPositionDetails()
            ->withStatus($status)
            ->orderBy('id')
            ->get();
    }

    public function updateStatus(
        Application $application,
        ApplicationStatus $status
    ): array {
        $updated = $application->updateStatusIfNew($status);

        $current = $application->fresh('position:id,title');

        return [
            'success' => $updated,
            'application' => $current,
        ];
    }
}
