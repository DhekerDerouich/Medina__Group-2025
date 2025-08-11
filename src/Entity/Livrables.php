<?php

namespace App\Entity;

use App\Repository\LivrablesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LivrablesRepository::class)]
class Livrables
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $date_ajout = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    private ?string $typeFichier = null;

    #[ORM\ManyToOne(inversedBy: 'livrables')]
    private ?Stagiaires $stagiaire = null;

    #[ORM\ManyToOne(inversedBy: 'livrables')]
    private ?Stages $stage = null;

    #[ORM\OneToMany(mappedBy: 'livrable', targetEntity: LivrableFichier::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $fichiers;

    public function __construct()
    {
        $this->fichiers = new ArrayCollection();
        $this->date_ajout = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateAjout(): ?\DateTimeInterface
    {
        return $this->date_ajout;
    }

    public function setDateAjout(\DateTimeInterface $date_ajout): static
    {
        $this->date_ajout = $date_ajout;
        return $this;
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

    public function getTypeFichier(): ?string
    {
        return $this->typeFichier;
    }

    public function setTypeFichier(string $typeFichier): static
    {
        $this->typeFichier = $typeFichier;
        return $this;
    }

    public function getStagiaire(): ?Stagiaires
    {
        return $this->stagiaire;
    }

    public function setStagiaire(?Stagiaires $stagiaire): static
    {
        $this->stagiaire = $stagiaire;
        return $this;
    }

    public function getStage(): ?Stages
    {
        return $this->stage;
    }

    public function setStage(?Stages $stage): static
    {
        $this->stage = $stage;
        return $this;
    }

    /**
     * @return Collection<int, LivrableFichier>
     */
    public function getFichiers(): Collection
    {
        return $this->fichiers;
    }

    public function addFichier(LivrableFichier $fichier): static
    {
        if (!$this->fichiers->contains($fichier)) {
            $this->fichiers->add($fichier);
            $fichier->setLivrable($this);
        }
        return $this;
    }

    public function removeFichier(LivrableFichier $fichier): static
    {
        if ($this->fichiers->removeElement($fichier)) {
            if ($fichier->getLivrable() === $this) {
                $fichier->setLivrable(null);
            }
        }
        return $this;
    }
}