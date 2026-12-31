<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ApplicationSource: string
{
    use HasOptions;

    case LinkedIn = 'linkedin';
    case Firmenwebsite = 'firmenwebsite';
    case Karriereportal = 'karriereportal';
    case Empfehlung = 'empfehlung';
    case Sonstiges = 'sonstiges';

    public function label(): string
    {
        return match ($this) {
            self::LinkedIn => 'LinkedIn',
            self::Firmenwebsite => 'Firmenwebsite',
            self::Karriereportal => 'Karriereportal',
            self::Empfehlung => 'Empfehlung',
            self::Sonstiges => 'Sonstiges',
        };
    }
}
