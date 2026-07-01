<?php

namespace App\Service;

use App\Entity\Soutenance;
use App\Repository\SoutenanceRepository;

/**
 * Vérifie les règles de non-conflit avant la programmation d'une soutenance :
 *  - une salle ne peut accueillir deux soutenances au même moment ;
 *  - un enseignant ne peut être membre de deux jurys au même moment.
 */
class SoutenanceConflictChecker
{
    public function __construct(private readonly SoutenanceRepository $soutenanceRepository)
    {
    }

    /**
     * @return string[] Liste des messages d'erreur (vide si aucun conflit)
     */
    public function check(Soutenance $soutenance): array
    {
        $errors = [];

        $salle = $soutenance->getSalle();
        $date = $soutenance->getDate();
        $heure = $soutenance->getHeure();
        $excludeId = $soutenance->getId();

        if ($salle && $date && $heure) {
            if (count($this->soutenanceRepository->findConflitsSalle($salle, $date, $heure, $excludeId)) > 0) {
                $errors[] = sprintf(
                    'La salle "%s" est déjà occupée le %s à %s.',
                    $salle->getCode(),
                    $date->format('d/m/Y'),
                    $heure->format('H:i')
                );
            }

            foreach ($soutenance->getJury() as $enseignant) {
                if (count($this->soutenanceRepository->findConflitsEnseignant($enseignant, $date, $heure, $excludeId)) > 0) {
                    $errors[] = sprintf(
                        "L'enseignant %s participe déjà à un autre jury le %s à %s.",
                        $enseignant->getNomComplet(),
                        $date->format('d/m/Y'),
                        $heure->format('H:i')
                    );
                }
            }
        }

        return array_unique($errors);
    }
}
