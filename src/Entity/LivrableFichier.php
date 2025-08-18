<?php

namespace App\Entity;

use App\Repository\LivrableFichierRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: LivrableFichierRepository::class)]
#[Vich\Uploadable]
class LivrableFichier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]   
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $fichierName = null;

    #[Vich\UploadableField(mapping: 'livrables_files', fileNameProperty: 'fichierName')]
    private ?File $fichierFile = null;

    #[ORM\ManyToOne(inversedBy: 'fichiers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livrables $livrable = null;

    #[ORM\Column(length: 255)]
    private ?string $typeFichier = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFichierName(): ?string
    {
        return $this->fichierName;
    }

    public function setFichierName(?string $fichierName): static
    {
        $this->fichierName = $fichierName;
        return $this;
    }

    public function getFichierFile(): ?File
    {
        return $this->fichierFile;
    }

    public function setFichierFile(?File $fichierFile = null): static
    {
        $this->fichierFile = $fichierFile;
        return $this;
    }

    public function getLivrable(): ?Livrables
    {
        return $this->livrable;
    }

    public function setLivrable(?Livrables $livrable): static
    {
        $this->livrable = $livrable;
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
}
