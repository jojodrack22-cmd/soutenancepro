<?php

namespace App\Controller\Enseignant;

use App\Entity\User;
use App\Repository\EnseignantRepository;
use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/enseignant')]
#[IsGranted('ROLE_ENSEIGNANT')]
class SoutenanceController extends AbstractController
{
    #[Route('/mes-soutenances', name: 'enseignant_mes_soutenances')]
    public function mesSoutenances(EnseignantRepository $enseignantRepository, SoutenanceRepository $soutenanceRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $enseignant = $enseignantRepository->findOneBy(['user' => $user]);

        return $this->render('enseignant/soutenance/mes_soutenances.html.twig', [
            'enseignant' => $enseignant,
            'soutenances' => $enseignant ? $soutenanceRepository->findByEnseignant($enseignant) : [],
        ]);
    }

    #[Route('/mes-jurys', name: 'enseignant_mes_jurys')]
    public function mesJurys(EnseignantRepository $enseignantRepository, SoutenanceRepository $soutenanceRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $enseignant = $enseignantRepository->findOneBy(['user' => $user]);

        return $this->render('enseignant/soutenance/mes_jurys.html.twig', [
            'enseignant' => $enseignant,
            'soutenances' => $enseignant ? $soutenanceRepository->findByEnseignant($enseignant) : [],
        ]);
    }
}
