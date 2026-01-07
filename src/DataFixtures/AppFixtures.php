<?php
namespace App\DataFixtures;

use App\Entity\DemandeRdv;
use App\Entity\Patient;
use App\Enum\Prestation;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $patients = [];

        for ($i = 1; $i <= 15; $i++) {
            $p = (new Patient())
                ->setNom("Nom$i")
                ->setPrenom("Prenom$i")
                ->setTelephone("7700000" . str_pad((string)$i, 2, "0", STR_PAD_LEFT))
                ->setAdresse("Dakar");

            $manager->persist($p);
            $patients[] = $p;
        }

        for ($j = 1; $j <= 30; $j++) {
            $d = new DemandeRdv();
            $d->setPatient($patients[array_rand($patients)]);
            $d->setSpecialite(Specialite::cases()[array_rand(Specialite::cases())]);
            $d->setPrestation(Prestation::cases()[array_rand(Prestation::cases())]);

            $date = new \DateTimeImmutable('+' . rand(1, 14) . ' days');
            $heure = new \DateTimeImmutable('today ' . rand(8, 16) . ':' . (rand(0, 1) ? '00' : '30'));

            $d->setDateSouhaitee($date);
            $d->setHeureSouhaitee($heure);
            $d->setMotif("Motif $j");

            // majorité EN_ATTENTE
            $d->setStatut(rand(1, 100) <= 70 ? StatutDemande::EN_ATTENTE : (rand(0,1) ? StatutDemande::VALIDEE : StatutDemande::REFUSEE));

            $manager->persist($d);
        }

        $manager->flush();
    }
}
