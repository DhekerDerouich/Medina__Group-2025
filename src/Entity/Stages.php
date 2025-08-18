<?php

namespace App\Entity;
use App\Entity\Stagiaires;
use App\Repository\StagesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StagesRepository::class)]
class Stages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(min: 3, max: 255, minMessage: 'Le titre doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    #[Assert\Length(min: 10, max: 255, minMessage: 'La description doit contenir au moins {{ limit }} caractères.', maxMessage: 'La description ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de début est obligatoire.')]
    private ?\DateTime $date_debut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de fin est obligatoire.')]
    #[Assert\GreaterThan(
        propertyPath: 'date_debut',
        message: 'La date de fin doit être postérieure à la date de début.'
    )]
    private ?\DateTime $date_fin = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'L\'encadreur est obligatoire.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'L\'encadreur doit contenir au moins {{ limit }} caractères.', maxMessage: 'L\'encadreur ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $encadreur = null;

    /**
     * @var Collection<int, Livrables>
     */
    #[ORM\OneToMany(targetEntity: Livrables::class, mappedBy: 'stage')]
    private Collection $livrables;


    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le département est obligatoire.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Le département doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le département ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $departement = null;


    #[ORM\OneToOne(inversedBy: 'stage', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true, unique: true)]
    private ?Stagiaires $stagiaire = null;


    public function __construct()
    {
        $this->livrables = new ArrayCollection();
        $this->stagiaires = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->date_debut;
    }

    public function setDateDebut(\DateTime $date_debut): static
    {
        $this->date_debut = $date_debut;
        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->date_fin;
    }

    public function setDateFin(\DateTime $date_fin): static
    {
        $this->date_fin = $date_fin;
        return $this;
    }

    public function getEncadreur(): ?string
    {
        return $this->encadreur;
    }

    public function setEncadreur(string $encadreur): static
    {
        $this->encadreur = $encadreur;
        return $this;
    }

    /**
     * @return Collection<int, Livrables>
     */
    public function getLivrables(): Collection
    {
        return $this->livrables;
    }

    public function addLivrable(Livrables $livrable): static
    {
        if (!$this->livrables->contains($livrable)) {
            $this->livrables->add($livrable);
            $livrable->setStage($this);
        }
        return $this;
    }

    public function removeLivrable(Livrables $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            if ($livrable->getStage() === $this) {
                $livrable->setStage(null);
            }
        }
        return $this;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(string $departement): static
    {
        $this->departement = $departement;
        return $this;
    }

    /*public function getIdStages(): ?Stagiaires
    {
        return $this->id_stages;
    }

    public function setIdStages(?Stagiaires $id_stages): static
    {
        $this->id_stages = $id_stages;

        return $this;
    }*/
    public function getStagiaire(): ?Stagiaires
    {
        return $this->stagiaire;
    }

    public function setStagiaire(?Stagiaires $stagiaire): static
    {
        $this->stagiaire = $stagiaire;
        return $this;
    }

}
