<?php

namespace App\BLL;

use App\Entity\Contacto;
use App\Repository\CiudadRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ContactoBLL extends BaseApiBLL
{
    public function __construct(
        private CiudadRepository $ciudadRepository,
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {
        parent::__construct($entityManager, $validator);
    }

    public function nuevoContacto(
        string $nombre,
        string $telefono,
        int $edad,
        int $idCiudad
    ): array {
        $contacto = new Contacto();
        $contacto->setNombre($nombre);
        $contacto->setTelefono($telefono);
        $contacto->setEdad($edad);
        $ciudad = $this->ciudadRepository->find($idCiudad);
        $contacto->setCiudad($ciudad);

        return $this->guardaValidando($contacto);
    }

    protected function toArray($entity): ?array
    {
        if (is_null($entity))
            return null;

        if (!$entity instanceof Contacto)
            throw new Exception("La entidad $entity no es un contacto");

        return [
            'id' => $entity->getId(),
            'nombre' => $entity->getNombre(),
            'telefono' => $entity->getTelefono(),
            'fechaAlta' => $entity->getFechaAlta(),
            'ciudad' => $entity->getCiudad(),
            'edad' => $entity->getEdad()
        ];
    }
}
