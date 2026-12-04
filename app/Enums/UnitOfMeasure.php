<?php

namespace App\Enums;

enum UnitOfMeasure: string
{
    case Unit = 'UNIDAD';
    case Pound = 'LIBRA';
    case Box = 'CAJA';
    case Sheet = 'PLIEGO';
    case Ream = 'RESMA';
    case Roll = 'ROLLO';

    /**
     * Etiqueta para la interfaz.
     */
    public function label(): string
    {
        return match ($this) {
            self::Unit => 'Unidad',
            self::Pound => 'Libra',
            self::Box => 'Caja',
            self::Sheet => 'Pliego',
            self::Ream => 'Resma',
            self::Roll => 'Rollo',
        };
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
