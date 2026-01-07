<?php
namespace App\Service;

use App\Entity\DemandeRdv;
use App\Entity\Patient;
use App\Enum\StatutDemande;
use App\Repository\DemandeRdvRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;

class RdvService
{
    public function __construct(
        private PatientRepository $patientRepo,
        private DemandeRdvRepository $demandeRepo,
        private EntityManagerInterface $em
    ) {}

    // Crée ou récupère le patient par téléphone, puis crée la demande EN_ATTENTE
    public function creerDemande(
        string $nom,
        string $prenom,
        string $telephone,
        ?string $adresse,
        DemandeRdv $demande
    ): DemandeRdv {
        $telephone = trim($telephone);
        if ($telephone === '') {
            throw new \InvalidArgumentException('Téléphone obligatoire.');
        }

        $patient = $this->patientRepo->findOneBy(['telephone' => $telephone]);
        if (!$patient) {
            $patient = (new Patient())
                ->setNom($nom)
                ->setPrenom($prenom)
                ->setTelephone($telephone)
                ->setAdresse($adresse);

            $this->em->persist($patient);
        }

        $demande->setPatient($patient);
        $demande->setStatut(StatutDemande::EN_ATTENTE);

        $this->em->persist($demande);
        $this->em->flush();

        return $demande;
    }

    public function valider(int $demandeId): void
    {
        $demande = $this->demandeRepo->find($demandeId);
        if (!$demande) throw new \RuntimeException("Demande introuvable.");

        $demande->setStatut(StatutDemande::VALIDEE);
        $this->em->flush();
    }

    public function refuser(int $demandeId): void
    {
        $demande = $this->demandeRepo->find($demandeId);
        if (!$demande) throw new \RuntimeException("Demande introuvable.");

        $demande->setStatut(StatutDemande::REFUSEE);
        $this->em->flush();
    }
}
