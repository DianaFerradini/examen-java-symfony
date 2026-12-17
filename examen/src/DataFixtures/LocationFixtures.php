<?php

namespace App\DataFixtures;

use App\Entity\Location;
use App\Enum\Materiel;
use App\Enum\StatutLocation;
use App\Repository\ClientRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LocationFixtures extends Fixture
{

    public function __construct(private readonly ClientRepository $repo) {}
    public function load(ObjectManager $manager): void
    {
        $clients = $this->repo->findAll();
        $data = [
            [Materiel::CHAISE, 10, $clients[0], '2026-01-01', '2026-01-10', StatutLocation::TERMINEE],
            [Materiel::SONO, 5, $clients[1], '2026-02-01', '2026-02-05', StatutLocation::TERMINEE],
            [Materiel::BACHE, 1, $clients[2], '2026-03-01', '2026-03-15', StatutLocation::TERMINEE],
            [Materiel::CHAISE, 20, $clients[3], '2027-04-01', '2027-04-15', StatutLocation::ENATTENTE],
            [Materiel::SONO, 2, $clients[4], '2026-12-01', '2026-12-10', StatutLocation::ENCOURS]
        ];
        foreach ($data as [$materiel, $quantite, $client, $dateDebut, $dateFin, $statut]) {
            $location = (new Location())
                ->setMateriel($materiel)
                ->setQuantite($quantite)
                ->setClient($client)
                ->setDebutAt(new \DateTime($dateDebut))
                ->setFinAt(new \DateTime($dateFin))
                ->setStatut($statut);
            $manager->persist($location);
        }

        $manager->flush();
    }
}
