<?php

namespace App\Repository;

use App\Entity\Contacto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contacto>
 */
class ContactoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contacto::class);
    }

    /**
     * @return Contacto[] Returns an array of Contacto objects
     */
    public function findByNombre(string $nombre): array
    {
        return $this->findBy([
            'nombre' => $nombre
        ]);
    }

    public function findByNombreOTelefono(?string $texto): array
    {
        $qb = $this->createQueryBuilder('contacto');
        $qb->select('contacto')
            ->innerJoin('contacto.ciudad', 'ciudad')
            ->addSelect('ciudad')
        ;

        if ($texto && strlen($texto) > 0) {
            $qb->andWhere(
                $qb->expr()->orX(
                    'contacto.nombre LIKE :texto',
                    'contacto.telefono LIKE :texto'
                )
            )
                ->setParameter('texto', '%' . $texto . '%')
            ;
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Contacto[] Returns an array of Contacto objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

}
