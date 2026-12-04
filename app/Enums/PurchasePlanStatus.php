<?php

namespace App\Enums;

enum PurchasePlanStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';

    /**
     * Etiqueta para la interfaz.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Borrador',
            self::Submitted => 'Enviado',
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
