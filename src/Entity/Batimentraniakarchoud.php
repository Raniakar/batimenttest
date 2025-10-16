<?php

namespace App\Entity;

use App\Repository\BatimentraniakarchoudRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BatimentraniakarchoudRepository::class)]
class Batimentraniakarchoud
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

   
    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbEtage = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateConstration = null;

    #[ORM\Column(length: 255)]

    private ?string $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbEtage(): ?int
    {
        return $this->nbEtage;
    }

    public function setNbEtage(?int $nbEtage): static
    {
        $this->nbEtage = $nbEtage;

        return $this;
    }

    public function getDateConstration(): ?\DateTime
    {
        return $this->dateConstration;
    }

    public function setDateConstration(?\DateTime $dateConstration): static
    {
        $this->dateConstration = $dateConstration;

        return $this;
    }


    

    public function getDisponible(): ?string
    {
        return $this->disponible;
    }

    public function setDisponible(?string $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }
}
