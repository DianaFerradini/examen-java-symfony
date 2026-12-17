<?php

namespace App\Enum;

enum Materiel: string {
    case CHAISE = 'chaise';
    case SONO = 'sono';
    case BACHE = 'bache';

    public function label(): string {
        return match ($this) {
            self::CHAISE => "Chaise",
            self::SONO => "Sono",
            self::BACHE => "Bâche"
        };
    }
}