<?php

namespace App\Controller;

use App\Entity\DemandeRdv;
use App\Repository\DemandeRdvRepository;
use App\Service\RdvService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PatientController extends AbstractController
{
    #[Route('/demande-rdv', name: 'patient_demande', methods: ['GET','POST'])]
    public function nouvelleDemande(Request $request, RdvService $service): Response
    {
        $demande = new DemandeRdv();

        if ($request->isMethod('POST')) {

            $nom = (string) $request->request->get('nom', '');
            $prenom = (string) $request->request->get('prenom', '');
            $telephone = (string) $request->request->get('telephone', '');
            $adresse = $request->request->get('adresse');

            $specialite = $request->request->get('specialite');
            $prestation = $request->request->get('prestation');
            $date = $request->request->get('dateSouhaitee');
            $heure = $request->request->get('heureSouhaitee');
            $motif = $request->request->get('motif');

            $demande->setMotif($motif ?: null);

            if ($date) $demande->setDateSouhaitee(new \DateTimeImmutable($date));
            if ($heure) $demande->setHeureSouhaitee(new \DateTimeImmutable('today '.$heure));

            $demande->setSpecialite(\App\Enum\Specialite::from($specialite));
            $demande->setPrestation(\App\Enum\Prestation::from($prestation));

            $saved = $service->creerDemande($nom, $prenom, $telephone, $adresse, $demande);

            return $this->redirectToRoute('patient_mes_demandes', [
                'tel' => $saved->getPatient()->getTelephone()
            ]);
        }

        return $this->render('patient/demande.html.twig');
    }

    #[Route('/mes-demandes', name: 'patient_mes_demandes', methods: ['GET'])]
    public function mesDemandes(Request $request, DemandeRdvRepository $repo): Response
    {
        $tel = (string) $request->query->get('tel', '');

        $demandes = [];
        if ($tel !== '') {
            $demandes = $repo->findByPatientTelephone($tel);
        }

        return $this->render('patient/mes_demandes.html.twig', [
            'tel' => $tel,
            'demandes' => $demandes,
        ]);
    }
}
