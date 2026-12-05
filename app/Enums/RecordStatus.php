<?php

namespace App\Enums;

// Filtro por is_active en catálogos.
enum RecordStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    /**
     * Etiqueta para la interfaz.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Habilitados',
            self::Inactive => 'Deshabilitados',
        };
    }

    /**
     * Valor de la columna is_active.
     */
    public function isActive(): bool
    {
        return $this === self::Active;
    }

    /**
     * Opciones para selects.
     *
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases(),
        );
    }
}
