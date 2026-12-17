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
            [Materiel::CHAISE, 150, $clients[0], '2027-01-09', '2027-01-10', StatutLocation::ENATTENTE],
            [Materiel::BACHE, 2, $clients[1], '2027-01-15', '2027-01-18', StatutLocation::ENATTENTE],
            [Materiel::SONO, 1, $clients[2], '2027-02-01', '2027-02-01', StatutLocation::CONFIRMEE],
            [Materiel::CHAISE, 80, $clients[3], '2027-01-10', '2027-01-14', StatutLocation::CONFIRMEE],
            [Materiel::CHAISE, 40, $clients[4], '2026-03-01', '2026-03-04', StatutLocation::RENDUE]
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
