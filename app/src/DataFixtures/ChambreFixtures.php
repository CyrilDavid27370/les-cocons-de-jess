<?php

namespace App\DataFixtures;

use App\Entity\Chambre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ChambreFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $chambre1 = new Chambre();
        $chambre1->setNom('La Suite du Verger');
        $chambre1->setDescription('Une suite lumineuse avec vue sur le verger, parfaite pour se ressourcer au calme. Lit king-size, salle de bain privative et petit coin salon.');
        $chambre1->setPrixNuit('95.00');
        $chambre1->setCapacite(4);
        $chambre1->setSuperficie('28.00');
        $chambre1->setActif(true);
        $chambre1->setPhoto('chambre_suite_verger.png.png');
        $manager->persist($chambre1);

        $chambre2 = new Chambre();
        $chambre2->setNom('Le Cocon des Bois');
        $chambre2->setDescription('Nichée dans une ambiance chaleureuse aux tons boisés, cette chambre offre une vue apaisante sur les arbres. Idéale pour une immersion nature.');
        $chambre2->setPrixNuit('85.00');
        $chambre2->setCapacite(2);
        $chambre2->setSuperficie('22.00');
        $chambre2->setActif(true);
        $chambre2->setPhoto('chambre_cocon_bois.jpg.jpg');
        $manager->persist($chambre2);

        $chambre3 = new Chambre();
        $chambre3->setNom('La Chambre du Jardin');
        $chambre3->setDescription('Une chambre douce et fleurie donnant directement sur le jardin. Ambiance cosy avec une décoration soignée aux couleurs pastel.');
        $chambre3->setPrixNuit('80.00');
        $chambre3->setCapacite(2);
        $chambre3->setSuperficie('20.00');
        $chambre3->setActif(true);
        $chambre3->setPhoto('chambre_jardin.jpg.jpg');
        $manager->persist($chambre3);

        $manager->flush();
    }
}