<?php

namespace App\Entity;

use App\Repository\ContactoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContactoRepository::class)]
class Contacto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $telefono = null;

    #[ORM\Column]
    private ?\DateTime $fechaAlta = null;

    #[ORM\ManyToOne(inversedBy: 'contactos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Ciudad $ciudad = null;

    #[ORM\Column]
    #[Assert\GreaterThanOrEqual(
        value: 18,
        message: "La edad del contacto tiene que ser mayor o igual que {{ compared_value }}"
    )]
    private ?int $edad = null;

    /****
     * Validaciones
     */
    #[Assert\IsTrue(
        message: "No cumple la restricción de edad de la ciudad"
    )]
    public function isEdadOk(): bool
    {
        if ($this->ciudad->getNombre() === "Alicante")
            return $this->edad >= 18;
        return $this->edad >= 25;
    }

    public function __construct()
    {
        $this->fechaAlta = new \DateTime();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): static
    {
        $this->telefono = $telefono;

        return $this;
    }

    public function getFechaAlta(): ?\DateTime
    {
        return $this->fechaAlta;
    }

    public function setFechaAlta(\DateTime $fechaAlta): static
    {
        $this->fechaAlta = $fechaAlta;

        return $this;
    }

    public function getCiudad(): ?Ciudad
    {
        return $this->ciudad;
    }

    public function setCiudad(?Ciudad $ciudad): static
    {
        $this->ciudad = $ciudad;

        return $this;
    }

    public function getEdad(): ?int
    {
        return $this->edad;
    }

    public function setEdad(int $edad): static
    {
        $this->edad = $edad;

        return $this;
    }
}
