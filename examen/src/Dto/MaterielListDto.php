<?php

namespace App\Dto;

use App\Enum\Materiel;

final readonly class MaterielListDto {
    public function __construct(){
        Materiel::CHAISE;
        Materiel::BACHE;
        Materiel::SONO;
    }
}