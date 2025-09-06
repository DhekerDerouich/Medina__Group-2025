<?php

namespace App\Entity;
use App\Entity\Stages;
use App\Repository\StagiairesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;


#[ORM\Entity(repositoryClass: StagiairesRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé.')]
#[UniqueEntity(fields: ['cin'], message: 'Ce CIN est déjà utilisé.')]
#[UniqueEntity(fields: ['telephone'], message: 'Ce numéro de téléphone est déjà utilisé.')]

class Stagiaires
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Email(message: 'L\'email {{ value }} n\'est pas valide.')]
    private ?string $email = null;

    #[ORM\Column]
    #[Assert\Positive(message: 'Le numéro de téléphone doit être un entier positif.')]
    #[Assert\Length(min: 8, max: 8, exactMessage: 'Le téléphone doit contenir exactement {{ limit }} chiffres.')]

    private ?int $telephone = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'L\'établissement est obligatoire.')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'L\'établissement doit contenir au moins {{ limit }} caractères.', maxMessage: 'L\'établissement ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $etablissement = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateCreation = null;


    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255, maxMessage: 'La remarque ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $remarque = null;

    /**
     * @var Collection<int, Livrables>
     */
    #[ORM\OneToMany(targetEntity: Livrables::class, mappedBy: 'stagiaire')]

    private Collection $livrables;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le statut est obligatoire.')]
    #[Assert\Choice(choices: ['actif', 'inactif'], message: 'Le statut doit être "actif" ou "inactif".')]
    private ?string $status = null;

    /**
     * @var Collection<int, Stages>
     */
    #[ORM\OneToOne(mappedBy: 'stagiaire', cascade: ['persist'])]
    private ?Stages $stage = null;

    #[ORM\Column]
    private ?string $cin = null;

    #[ORM\Column]
    private ?float $note = null;
   #[ORM\OneToOne(targetEntity: Evaluation::class, mappedBy: 'stagiaire', cascade: ['persist', 'remove'])]
    private ?Evaluation $evaluation = null;



    public function __construct()
    {
        $this->livrables = new ArrayCollection();
        $this->stages = new ArrayCollection();
        $this->dateCreation = new \DateTime(); 
    }
    public function getEvaluation(): ?Evaluation
    {
        return $this->evaluation;
    }

    public function setEvaluation(?Evaluation $evaluation): self
    {
        $this->evaluation = $evaluation;
        if ($evaluation && $evaluation->getStagiaire() !== $this) {
            $evaluation->setStagiaire($this);
        }
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): ?int
    {
        return $this->telephone;
    }

    public function setTelephone(?int $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getEtablissement(): ?string
    {
        return $this->etablissement;
    }

    public function setEtablissement(string $etablissement): static
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;  // Changé pour correspondre à la nouvelle propriété
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;  // Changé pour correspondre
        return $this;
    }


    public function getRemarque(): ?string
    {
        return $this->remarque;
    }

    public function setRemarque(?string $remarque): static
    {
        $this->remarque = $remarque;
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
            $livrable->setStagiaire($this);
        }
        return $this;
    }

    public function removeLivrable(Livrables $livrable): static
    {
        if ($this->livrables->removeElement($livrable)) {
            if ($livrable->getStagiaire() === $this) {
                $livrable->setStagiaire(null);
            }
        }
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return Collection<int, Stages>
     */
    public function getStage(): ?Stages
    {
        return $this->stage;
    }

    public function setStage(?Stages $stage): static
    {
        $this->stage = $stage;
        if ($stage && $stage->getStagiaire() !== $this) {
            $stage->setStagiaire($this);
        }
        return $this;
    }

    public function getCin(): ?string
    {
        return $this->cin;
    }

    public function setCin(string $cin): static
    {
        $this->cin = $cin;

        return $this;
    }

   public function getNote(): ?float
    {
        return $this->note;
    }

    public function setNote(?float $note): static
    {
        $this->note = $note;
        return $this;
    }



}
