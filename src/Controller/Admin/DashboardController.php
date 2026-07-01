<?php

namespace App\Controller\Admin;

use App\Repository\EnseignantRepository;
use App\Repository\EtudiantRepository;
use App\Repository\SalleRepository;
use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(
        EtudiantRepository $etudiantRepository,
        EnseignantRepository $enseignantRepository,
        SalleRepository $salleRepository,
        SoutenanceRepository $soutenanceRepository,
    ): Response {
        return $this->render('admin/dashboard/index.html.twig', [
            'nbEtudiants' => count($etudiantRepository->findAll()),
            'nbEnseignants' => count($enseignantRepository->findAll()),
            'nbSalles' => count($salleRepository->findAll()),
            'nbSoutenances' => count($soutenanceRepository->findAll()),
            'prochainesSoutenances' => $soutenanceRepository->searchByDate(null),
        ]);
    }
}
