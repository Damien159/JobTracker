<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DocumentType: string
{
    use HasOptions;

    case Lebenslauf = 'lebenslauf';
    case Anschreiben = 'anschreiben';
    case Sonstiges = 'sonstiges';

    public function label(): string
    {
        return match ($this) {
            self::Lebenslauf => 'Lebenslauf',
            self::Anschreiben => 'Anschreiben',
            self::Sonstiges => 'Sonstiges',
        };
    }
}
