<?php

namespace App\Enum;

enum StatutLocation: string {
    case ENATTENTE = 'en_attente';
    case ENCOURS = 'en_cours';
    case TERMINEE = 'terminee';

    public function label(): string {
        return match ($this) {
            self::ENATTENTE => "En attente",
            self::ENCOURS => "En cours",
            self::TERMINEE => "Terminée"
        };
    }
}