<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case Shortlisted = 'shortlisted';
    case Declined = 'declined';

    public static function decisions(): array
    {
        return [self::Shortlisted->value, self::Declined->value];
    }
}
