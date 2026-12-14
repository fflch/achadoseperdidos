<?php

declare(strict_types=1);

namespace App\Enums;

enum ItemStatus: string
{
    case Available = 'disponivel';
    case Delivered = 'entregue';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Disponível',
            self::Delivered => 'Entregue',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'badge-success',
            self::Delivered => 'badge-primary',
        };
    }

    public function isAvailable(): bool
    {
        return $this === self::Available;
    }
}
