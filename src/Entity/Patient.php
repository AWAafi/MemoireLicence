<?php



namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection; // Importation nécessaire
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

use App\Repository\PatientRepository;

#[ORM\Entity(repositoryClass: PatientRepository::class)]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $numeroPatient = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(length: 255)]
    private ?string $sexe = null;

    #[ORM\Column(length: 255)]
    private ?string $profession = null;

    #[ORM\Column(length: 255)]
    private ?string $tel = null;

    #[ORM\OneToMany(mappedBy: 'patient', targetEntity: Rendezvous::class)]
    private Collection $rendezvous;
    

    public function __construct()
    {
        $this->rendezvouss = new ArrayCollection(); // Utilisation de ArrayCollection
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroPatient(): ?string
    {
        return $this->numeroPatient;
    }

    public function setNumeroPatient(string $numeroPatient): static
    {
        $this->numeroPatient = $numeroPatient;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeInterface
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTimeInterface $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    public function getProfession(): ?string
    {
        return $this->profession;
    }

    public function setProfession(string $profession): static
    {
        $this->profession = $profession;

        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }

    /**
     * @return Collection<int, Rendezvous>
     */
    public function getRendezvous(): Collection
    {
        return $this->rendezvouss;
    }

    public function addRendezvous(Rendezvous $rendezvous): static
    {
        if (!$this->rendezvouss->contains($rendezvous)) {
            $this->rendezvouss->add($rendezvous);
            $rendezvous->setMedecin($this);
        }

        return $this;
    }

    public function removeRendezvous(Rendezvous $rendezvous): static
    {
        if ($this->rendezvouss->removeElement($rendezvous)) {
            // set the owning side to null (unless already changed)
            if ($rendezvous->getMedecin() === $this) {
                $rendezvous->setMedecin(null);
            }
        }

        return $this;
    }
    public function __toString(): string
    {
        return $this->numeroPatient ?? ''; // Vous pouvez choisir la représentation qui vous convient le mieux
    }
    
}
