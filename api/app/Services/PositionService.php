<?php

namespace App\Services;

use App\Models\Position;

class PositionService
{
    public function __construct() {}

    public function getPositions()
    {
        return Position::orderBy('id')->get(['id', 'title']);
    }
}
