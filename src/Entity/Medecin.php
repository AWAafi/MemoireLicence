<?php

namespace App\Entity;

use App\Repository\MedecinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MedecinRepository::class)]
class Medecin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $specialite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tel = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\OneToMany(mappedBy: 'medecin', targetEntity: Disponibilite::class)]
    private Collection $disponibilites;

    #[ORM\OneToMany(mappedBy: 'medecin', targetEntity: Rendezvous::class)]
    private Collection $rendezvouss;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $joursdisponible = [];

    public function __construct()
    {
        $this->disponibilites = new ArrayCollection();
        $this->rendezvouss = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getSpecialite(): ?string
    {
        return $this->specialite;
    }

    public function setSpecialite(?string $specialite): self
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(?string $tel): self
    {
        $this->tel = $tel;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getJoursdisponible(): ?array
    {
        return $this->joursdisponible;
    }

    public function setJoursdisponible(?array $joursdisponible): self
    {
        $this->joursdisponible = $joursdisponible;
        return $this;
    }

    /**
     * @return Collection<int, Disponibilite>
     */
    public function getDisponibilites(): Collection
    {
        return $this->disponibilites;
    }

    public function addDisponibilite(Disponibilite $disponibilite): self
    {
        if (!$this->disponibilites->contains($disponibilite)) {
            $this->disponibilites[] = $disponibilite;
            $disponibilite->setMedecin($this);
        }
        return $this;
    }

    public function removeDisponibilite(Disponibilite $disponibilite): self
    {
        if ($this->disponibilites->removeElement($disponibilite)) {
            if ($disponibilite->getMedecin() === $this) {
                $disponibilite->setMedecin(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Rendezvous>
     */
    public function getRendezvouss(): Collection
    {
        return $this->rendezvouss;
    }

    public function addRendezvous(Rendezvous $rendezvous): self
    {
        if (!$this->rendezvouss->contains($rendezvous)) {
            $this->rendezvouss[] = $rendezvous;
            $rendezvous->setMedecin($this);
        }
        return $this;
    }

    public function removeRendezvous(Rendezvous $rendezvous): self
    {
        if ($this->rendezvouss->removeElement($rendezvous)) {
            if ($rendezvous->getMedecin() === $this) {
                $rendezvous->setMedecin(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom ?? ''; // Représentation par défaut
    }

    /**
     * @return array
     */
    public function getJoursDisponibles(): array
    {
        $joursDisponibles = [];
        foreach ($this->disponibilites as $disponibilite) {
            $joursDisponibles[] = $disponibilite->getJour(); // Assurez-vous que 'jour' est un champ dans Disponibilite
        }
        return $joursDisponibles;
    }

    /**
     * @param array $joursDisponibles
     */
    public function setJoursDisponibles(array $joursDisponibles): void
    {
        $this->joursdisponible = $joursDisponibles;
    }
    /**
     * @ORM\Column(type="time", nullable=true)
     */
    private $heureDebut;

    public function getHeureDebut(): ?\DateTimeInterface
    {
        return $this->heureDebut;
    }

    public function setHeureDebut(?\DateTimeInterface $heureDebut): self
    {
        return $this->heureDebut = $heureDebut;
       
}
/**
     * @ORM\Column(type="time", nullable=true)
     */
    private $heureFin;

    public function getHeureFin(): ?\DateTimeInterface
    {
        return $this->heureDebut;
    }

    public function setHeureFin(?\DateTimeInterface $heureFin): self
    {
        return $this->heureFin = $heureFin;
       
}
}
