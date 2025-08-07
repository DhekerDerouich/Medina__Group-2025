<?php

namespace App\Entity;

use App\Repository\StagesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StagesRepository::class)]
class Stages
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_d = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_f = null;

    #[ORM\Column(length: 255)]
    private ?string $encadrant = null;

    /**
     * @var Collection<int, Livrables>
     */
    #[ORM\OneToMany(targetEntity: Livrables::class, mappedBy: 'stage')]
    private Collection $livrables;

    #[ORM\Column(length: 255)]
    private ?string $departement = null;

    public function __construct()
    {
        $this->livrables = new ArrayCollection();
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

   

    public function getDateD(): ?\DateTime
    {
        return $this->date_d;
    }

    public function setDateD(\DateTime $date_d): static
    {
        $this->date_d = $date_d;

        return $this;
    }

    public function getDateF(): ?\DateTime
    {
        return $this->date_f;
    }

    public function setDateF(\DateTime $date_f): static
    {
        $this->date_f = $date_f;

        return $this;
    }

    public function getEncadrant(): ?string
    {
        return $this->encadrant;
    }

    public function setEncadrant(string $encadrant): static
    {
        $this->encadrant = $encadrant;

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
            // set the owning side to null (unless already changed)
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
}
