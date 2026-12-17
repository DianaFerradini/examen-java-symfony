<?php

namespace App\Enum;

enum StatutLocation: string {
    case ENATTENTE = 'en_attente';
    case CONFIRMEE = 'confirmee';
    case ENCOURS = 'en_cours';
    case RENDUE = 'rendue';

    public function label(): string {
        return match ($this) {
            self::ENATTENTE => "En attente",
            self::CONFIRMEE => "Confirmée",
            self::ENCOURS => "En cours",
            self::RENDUE => "Rendue"
        };
    }
}