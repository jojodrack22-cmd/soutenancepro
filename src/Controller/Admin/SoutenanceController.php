<?php

namespace App\Controller\Admin;

use App\Entity\Soutenance;
use App\Form\SoutenanceType;
use App\Repository\SoutenanceRepository;
use App\Service\SoutenanceConflictChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/soutenances')]
#[IsGranted('ROLE_ADMIN')]
class SoutenanceController extends AbstractController
{
    #[Route('', name: 'admin_soutenance_index')]
    public function index(Request $request, SoutenanceRepository $soutenanceRepository): Response
    {
        $dateParam = $request->query->get('date');
        $date = null;
        if ($dateParam) {
            $date = \DateTimeImmutable::createFromFormat('Y-m-d', $dateParam) ?: null;
        }

        return $this->render('admin/soutenance/index.html.twig', [
            'soutenances' => $soutenanceRepository->searchByDate($date),
            'dateParam' => $dateParam,
        ]);
    }

    #[Route('/nouvelle', name: 'admin_soutenance_new')]
    public function new(Request $request, EntityManagerInterface $em, SoutenanceConflictChecker $conflictChecker): Response
    {
        $soutenance = new Soutenance();
        $form = $this->createForm(SoutenanceType::class, $soutenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($soutenance->getEtudiant() && $soutenance->getEtudiant()->getSoutenance()) {
                $this->addFlash('error', 'Cet étudiant a déjà une soutenance programmée.');
            } else {
                $conflits = $conflictChecker->check($soutenance);

                if (count($conflits) > 0) {
                    foreach ($conflits as $conflit) {
                        $this->addFlash('error', $conflit);
                    }
                } else {
                    $em->persist($soutenance);
                    $em->flush();

                    $this->addFlash('success', 'Soutenance programmée avec succès.');

                    return $this->redirectToRoute('admin_soutenance_index');
                }
            }
        }

        return $this->render('admin/soutenance/form.html.twig', [
            'form' => $form,
            'soutenance' => $soutenance,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_soutenance_edit')]
    public function edit(Soutenance $soutenance, Request $request, EntityManagerInterface $em, SoutenanceConflictChecker $conflictChecker): Response
    {
        $etudiantInitial = $soutenance->getEtudiant();
        $form = $this->createForm(SoutenanceType::class, $soutenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $nouvelEtudiant = $soutenance->getEtudiant();
            $etudiantChange = $nouvelEtudiant && (!$etudiantInitial || $etudiantInitial->getId() !== $nouvelEtudiant->getId());

            if ($etudiantChange && $nouvelEtudiant->getSoutenance()) {
                $this->addFlash('error', 'Cet étudiant a déjà une soutenance programmée.');
            } else {
                $conflits = $conflictChecker->check($soutenance);

                if (count($conflits) > 0) {
                    foreach ($conflits as $conflit) {
                        $this->addFlash('error', $conflit);
                    }
                } else {
                    $em->flush();

                    $this->addFlash('success', 'Soutenance modifiée avec succès.');

                    return $this->redirectToRoute('admin_soutenance_index');
                }
            }
        }

        return $this->render('admin/soutenance/form.html.twig', [
            'form' => $form,
            'soutenance' => $soutenance,
        ]);
    }

    #[Route('/{id}/annuler', name: 'admin_soutenance_delete', methods: ['POST'])]
    public function delete(Soutenance $soutenance, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-soutenance-'.$soutenance->getId(), $request->request->get('_token'))) {
            $em->remove($soutenance);
            $em->flush();
            $this->addFlash('success', 'Soutenance annulée avec succès.');
        }

        return $this->redirectToRoute('admin_soutenance_index');
    }
}
