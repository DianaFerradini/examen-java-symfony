<?php

namespace App\Dto;

use App\Enum\Materiel;

final readonly class MaterielListDto {
    public function __construct(
        string $reference,
        string $nomClient,
        string $tel,
        string $materiel,
        int $quantite,
        string $debut,
        string $fin,
        string $statut
    ){}
}