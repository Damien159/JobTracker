<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ApplicationType: string
{
    use HasOptions;

    case Ausschreibung = 'ausschreibung';
    case Initiativ = 'initiativ';

    public function label(): string
    {
        return match ($this) {
            self::Ausschreibung => 'Auf Ausschreibung',
            self::Initiativ => 'Initiativbewerbung',
        };
    }
}
