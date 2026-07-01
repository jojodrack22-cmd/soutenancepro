<?php

namespace App\Repository;

use App\Entity\Enseignant;
use App\Entity\Salle;
use App\Entity\Soutenance;
use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Soutenance>
 */
class SoutenanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Soutenance::class);
    }

    /**
     * @return Soutenance[]
     */
    public function searchByDate(?DateTimeInterface $date): array
    {
        $qb = $this->createQueryBuilder('s')
            ->orderBy('s.date', 'ASC')
            ->addOrderBy('s.heure', 'ASC');

        if ($date) {
            $qb->andWhere('s.date = :date')->setParameter('date', $date->format('Y-m-d'));
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Retourne les soutenances où une salle est déjà occupée à la même date/heure.
     *
     * @return Soutenance[]
     */
    public function findConflitsSalle(Salle $salle, DateTimeInterface $date, DateTimeInterface $heure, ?int $excludeId = null): array
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.salle = :salle')
            ->andWhere('s.date = :date')
            ->andWhere('s.heure = :heure')
            ->setParameter('salle', $salle)
            ->setParameter('date', $date->format('Y-m-d'))
            ->setParameter('heure', $heure->format('H:i:s'));

        if ($excludeId) {
            $qb->andWhere('s.id != :excludeId')->setParameter('excludeId', $excludeId);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Retourne les soutenances où un enseignant (président, rapporteur ou examinateur)
     * est déjà engagé dans un autre jury à la même date/heure.
     *
     * @return Soutenance[]
     */
    public function findConflitsEnseignant(Enseignant $enseignant, DateTimeInterface $date, DateTimeInterface $heure, ?int $excludeId = null): array
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.date = :date')
            ->andWhere('s.heure = :heure')
            ->andWhere('s.president = :enseignant OR s.rapporteur = :enseignant OR s.examinateur = :enseignant')
            ->setParameter('date', $date->format('Y-m-d'))
            ->setParameter('heure', $heure->format('H:i:s'))
            ->setParameter('enseignant', $enseignant);

        if ($excludeId) {
            $qb->andWhere('s.id != :excludeId')->setParameter('excludeId', $excludeId);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Toutes les soutenances où l'enseignant est membre du jury (président, rapporteur ou examinateur).
     *
     * @return Soutenance[]
     */
    public function findByEnseignant(Enseignant $enseignant): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.president = :enseignant OR s.rapporteur = :enseignant OR s.examinateur = :enseignant')
            ->setParameter('enseignant', $enseignant)
            ->orderBy('s.date', 'ASC')
            ->addOrderBy('s.heure', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
