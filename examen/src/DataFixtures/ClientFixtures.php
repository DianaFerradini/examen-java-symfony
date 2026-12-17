<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Repository\ClientRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClientFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            ['Amy Dieng', '771112233'],
            ['Mamadou Ndiaye', '771223344'],
            ['Fatou Diop', '771334455'],
            ['Cheikh Fall', '771445566'],
            ['Awa Ba', '771556677'],
        ];
        foreach ($data as $key => [$nom, $tel]) {
            $client = (new Client())
                    ->setNomComplet($nom)
                    ->setTelephone($tel);
            $manager->persist($client);
            
        }
        $manager->flush();
    }
}
