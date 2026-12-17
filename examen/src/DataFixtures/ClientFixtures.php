<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Repository\ClientRepository;
use App\Service\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClientFixtures extends Fixture
{
    public function __construct(private readonly ReferenceService $referenceService){}
    public function load(ObjectManager $manager): void
    {
        $data = [
            ['Awa Ndiaye', '771112233'],
            ['Modou Fall', '762223344'],
            ['Fatou Sarr', '783334455'],
            ['Cheikh Ba', '704445566'],
            ['Khady Gueye', '771556675'],
        ];
        foreach ($data as $key => [$nom, $tel]) {
            $client = (new Client())
                    ->setNomComplet($nom)
                    ->setTelephone($tel)
                    ->setReference($this->referenceService->generate());
            $manager->persist($client);
            
        }
        $manager->flush();
    }
}
