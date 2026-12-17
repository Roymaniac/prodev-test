<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['position_id', 'applicant_name', 'status'])]
class Application extends Model
{

    protected function casts(): array
    {
        return ['status' => ApplicationStatus::class];
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function scopeWithPositionDetails(Builder $query): Builder
    {
        return $query->with('position:id,title');
    }

    public function scopeForPosition(Builder $query, Position $position): Builder
    {
        return $query->where('position_id', $position->id);
    }

    public function scopeWithStatus(Builder $query, ?ApplicationStatus $status): Builder
    {
        return $query->when(
            $status,
            fn(Builder $query) => $query->where('status', $status->value)
        );
    }

    public function updateStatusIfNew(ApplicationStatus $status): bool
    {
        return static::query()
            ->whereKey($this->id)
            ->where('status', ApplicationStatus::New->value)
            ->update(['status' => $status->value]) > 0;
    }
}
