<?php

namespace App\Controller;

use App\Repository\DemandeRdvRepository;
use App\Service\RdvService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SecretaireController extends AbstractController
{
    #[Route('/secretaire/demandes', name: 'sec_demandes', methods: ['GET'])]
    public function listeDemandes(DemandeRdvRepository $repo): Response
    {
        return $this->render('secretaire/demandes.html.twig', [
            'demandes' => $repo->findAll()
        ]);
    }


    #[Route('/secretaire/demande/{id}/valider', name: 'sec_valider', methods: ['POST'])]
    public function valider(int $id, RdvService $service): Response
    {
        $service->valider($id);
        return $this->redirectToRoute('sec_demandes');
    }

    #[Route('/secretaire/demande/{id}/refuser', name: 'sec_refuser', methods: ['POST'])]
    public function refuser(int $id, RdvService $service): Response
    {
        $service->refuser($id);
        return $this->redirectToRoute('sec_demandes');
    }
}
