<?php

namespace App\Repository;

use App\Entity\Etudiant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Etudiant>
 */
class EtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiant::class);
    }

    /**
     * @return Etudiant[]
     */
    public function searchByNom(?string $nom): array
    {
        $qb = $this->createQueryBuilder('e')->orderBy('e.nom', 'ASC');

        if ($nom) {
            $qb->andWhere('e.nom LIKE :nom OR e.prenom LIKE :nom')
                ->setParameter('nom', '%'.$nom.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
