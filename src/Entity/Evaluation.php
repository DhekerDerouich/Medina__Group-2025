<?php

namespace App\Entity;

use App\Entity\Stagiaires;
use App\Entity\Stages;
use App\Repository\EvaluationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EvaluationRepository::class)]
class Evaluation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Stagiaires::class, inversedBy: 'evaluation')]
    #[ORM\JoinColumn(name: "stagiaire_id", referencedColumnName: "id", nullable: false, unique: true)]
    private ?Stagiaires $stagiaire = null;

    #[ORM\ManyToOne(targetEntity: Stages::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Stages $stage = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $ponctualite = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $motivation = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $capacite = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $autonomie = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $competence = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $equipe = null;

    #[ORM\Column(type: 'integer')] // Changed from string to integer
    private ?int $qualite = null;

    #[ORM\Column(length: 255)]
    private ?string $remarque = null;

    // Getters and setters
    public function getId(): ?int
    {
        return $this->id;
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

    public function getPonctualite(): ?int { return $this->ponctualite; }
    public function setPonctualite(?int $ponctualite): static { $this->ponctualite = $ponctualite; return $this; }

    public function getMotivation(): ?int { return $this->motivation; }
    public function setMotivation(?int $motivation): static { $this->motivation = $motivation; return $this; }

    public function getCapacite(): ?int { return $this->capacite; }
    public function setCapacite(?int $capacite): static { $this->capacite = $capacite; return $this; }

    public function getAutonomie(): ?int { return $this->autonomie; }
    public function setAutonomie(?int $autonomie): static { $this->autonomie = $autonomie; return $this; }

    public function getCompetence(): ?int { return $this->competence; }
    public function setCompetence(?int $competence): static { $this->competence = $competence; return $this; }

    public function getEquipe(): ?int { return $this->equipe; }
    public function setEquipe(?int $equipe): static { $this->equipe = $equipe; return $this; }

    public function getQualite(): ?int { return $this->qualite; }
    public function setQualite(?int $qualite): static { $this->qualite = $qualite; return $this; }

    public function getRemarque(): ?string
    {
        return $this->remarque;
    }

    public function setRemarque(string $remarque): static
    {
        $this->remarque = $remarque;
        return $this;
    }
}