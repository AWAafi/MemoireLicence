<?php

namespace App\Entity;

use App\Repository\RendezvousRepository;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RendezvousRepository::class)]
class Rendezvous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateRendezvous = null;

    #[ORM\Column(length: 255)]
    private ?string $motif = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\ManyToOne(targetEntity: Patient::class, inversedBy: 'rendezvouss')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient= null;

    #[ORM\ManyToOne(targetEntity: Medecin::class, inversedBy: 'rendezvouss')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Medecin $medecin = null;

    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateRendezvous(): ?\DateTimeInterface
    {
        return $this->dateRendezvous;
    }

    public function setDateRendezvous(\DateTimeInterface $dateRendezvous): static
    {
        $this->dateRendezvous = $dateRendezvous;
        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(string $motif): static
    {
        $this->motif = $motif;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }
   
     public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }
    
    public function getMedecin(): ?Medecin
    {
        return $this->medecin;
    }

    public function setMedecin(?Medecin $medecin): static
    {
        $this->medecin = $medecin;
        return $this;
    }
}


    
