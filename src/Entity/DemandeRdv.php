<?php
namespace App\Entity;

use App\Enum\Prestation;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use App\Repository\DemandeRdvRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRdvRepository::class)]
#[ORM\Table(name: 'demande')]
class DemandeRdv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'demandes')]
    #[ORM\JoinColumn(nullable: false)]
    private Patient $patient;

    #[ORM\Column(enumType: Specialite::class)]
    private Specialite $specialite;

    #[ORM\Column(enumType: Prestation::class)]
    private Prestation $prestation;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $dateSouhaitee;

    #[ORM\Column(type: 'time')]
    private \DateTimeInterface $heureSouhaitee;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $motif = null;

    #[ORM\Column(enumType: StatutDemande::class)]
    private StatutDemande $statut = StatutDemande::EN_ATTENTE;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->statut = StatutDemande::EN_ATTENTE;
    }

    public function getId(): ?int { return $this->id; }

    public function getPatient(): Patient { return $this->patient; }
    public function setPatient(Patient $patient): self { $this->patient = $patient; return $this; }

    public function getSpecialite(): Specialite { return $this->specialite; }
    public function setSpecialite(Specialite $specialite): self { $this->specialite = $specialite; return $this; }

    public function getPrestation(): Prestation { return $this->prestation; }
    public function setPrestation(Prestation $prestation): self { $this->prestation = $prestation; return $this; }

    public function getDateSouhaitee(): \DateTimeInterface { return $this->dateSouhaitee; }
    public function setDateSouhaitee(\DateTimeInterface $d): self { $this->dateSouhaitee = $d; return $this; }

    public function getHeureSouhaitee(): \DateTimeInterface { return $this->heureSouhaitee; }
    public function setHeureSouhaitee(\DateTimeInterface $h): self { $this->heureSouhaitee = $h; return $this; }

    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $motif): self { $this->motif = $motif; return $this; }

    public function getStatut(): StatutDemande { return $this->statut; }
    public function setStatut(StatutDemande $statut): self { $this->statut = $statut; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
