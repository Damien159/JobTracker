<?php

namespace App\Enums\Concerns;

/**
 * Gemeinsame Helfer für die String-Enums der Bewerbungsdaten.
 *
 * @phpstan-require-implements \BackedEnum
 */
trait HasOptions
{
    /** @return list<string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    /** Validierungsregel im Format "in:a,b,c" */
    public static function rule(): string
    {
        return 'in:'.implode(',', self::values());
    }

    /** Beschriftung für einen gespeicherten Wert, auch wenn er (noch) unbekannt ist */
    public static function labelFor(?string $value): string
    {
        return self::tryFrom((string) $value)?->label() ?? ucfirst((string) $value);
    }

    /** @return array<string, string> Wert => Beschriftung, für Auswahllisten */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    abstract public function label(): string;
}
