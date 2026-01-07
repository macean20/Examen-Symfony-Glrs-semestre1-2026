<?php

namespace App\Repository;

use App\Entity\DemandeRdv;
use App\Enum\StatutDemande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DemandeRdv>
 */
class DemandeRdvRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DemandeRdv::class);
    }

    /**
     * Récupérer les demandes d'un patient via son téléphone
     * (page "Mes demandes")
     */
    public function findByPatientTelephone(string $tel): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.patient', 'p')
            ->andWhere('p.telephone = :tel')
            ->setParameter('tel', $tel)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Liste secrétaire: toutes les demandes triées (plus récentes d'abord)
     */
    public function findAllOrderByCreatedAtDesc(): array
    {
        return $this->createQueryBuilder('d')
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Liste secrétaire: uniquement les demandes EN_ATTENTE
     */
    public function findEnAttente(): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.statut = :s')
            ->setParameter('s', StatutDemande::EN_ATTENTE)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Liste secrétaire: filtrer par statut (EN_ATTENTE / VALIDEE / REFUSEE)
     */
    public function findByStatut(StatutDemande $statut): array
    {
        return $this->createQueryBuilder('d')
            ->andWhere('d.statut = :s')
            ->setParameter('s', $statut)
            ->orderBy('d.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche avancée secrétaire (optionnel) :
     * filtrer par statut + téléphone + spécialité + prestation
     *
     * - $tel : null ou string
     * - $statut : null ou StatutDemande
     * - $specialite/$prestation : null ou Enum correspondante si tu veux
     */
    public function search(?string $tel, ?StatutDemande $statut = null, $specialite = null, $prestation = null): array
    {
        $qb = $this->createQueryBuilder('d')
            ->join('d.patient', 'p')
            ->orderBy('d.createdAt', 'DESC');

        if ($tel !== null && trim($tel) !== '') {
            $qb->andWhere('p.telephone = :tel')
               ->setParameter('tel', trim($tel));
        }

        if ($statut !== null) {
            $qb->andWhere('d.statut = :s')
               ->setParameter('s', $statut);
        }

        if ($specialite !== null) {
            $qb->andWhere('d.specialite = :sp')
               ->setParameter('sp', $specialite);
        }

        if ($prestation !== null) {
            $qb->andWhere('d.prestation = :pr')
               ->setParameter('pr', $prestation);
        }

        return $qb->getQuery()->getResult();
    }
}
