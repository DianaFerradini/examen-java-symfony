<?php

namespace App\Service;

class ReferenceService {
    private int $cpt = 0;

    public function generate(): string {
        $this->cpt++;
        return "SB-0".$this->cpt;
    }
}