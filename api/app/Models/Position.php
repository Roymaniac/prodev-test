<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title'])]
class Position extends Model
{
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
