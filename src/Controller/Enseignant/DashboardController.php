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
class DashboardController extends AbstractController
{
    #[Route('', name: 'enseignant_dashboard')]
    public function index(EnseignantRepository $enseignantRepository, SoutenanceRepository $soutenanceRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $enseignant = $enseignantRepository->findOneBy(['user' => $user]);

        $soutenances = $enseignant ? $soutenanceRepository->findByEnseignant($enseignant) : [];

        return $this->render('enseignant/dashboard/index.html.twig', [
            'enseignant' => $enseignant,
            'nbSoutenances' => count($soutenances),
            'soutenances' => $soutenances,
        ]);
    }
}
