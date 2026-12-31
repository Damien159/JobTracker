<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

/**
 * Stationen einer Bewerbung. Die Reihenfolge der Fälle ist der übliche Ablauf.
 */
enum ApplicationStatus: string
{
    use HasOptions;

    case Beworben = 'beworben';
    case Interview = 'interview';
    case Zusage = 'zusage';
    case Absage = 'absage';

    public function label(): string
    {
        return match ($this) {
            self::Beworben => 'Beworben',
            self::Interview => 'Interview',
            self::Zusage => 'Zusage',
            self::Absage => 'Absage',
        };
    }

    /** Farbton im Designsystem (resources/css/app.css, [data-status]); unbekannte Werte wirken wie "beworben" */
    public static function toneFor(?string $value): string
    {
        return (self::tryFrom((string) $value) ?? self::Beworben)->value;
    }
}
