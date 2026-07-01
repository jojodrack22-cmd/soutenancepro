<?php

namespace App\Controller\Admin;

use App\Entity\Salle;
use App\Form\SalleType;
use App\Repository\SalleRepository;
use App\Repository\SoutenanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/salles')]
#[IsGranted('ROLE_ADMIN')]
class SalleController extends AbstractController
{
    #[Route('', name: 'admin_salle_index')]
    public function index(SalleRepository $salleRepository): Response
    {
        return $this->render('admin/salle/index.html.twig', [
            'salles' => $salleRepository->findAllOrdered(),
        ]);
    }

    #[Route('/nouvelle', name: 'admin_salle_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $salle = new Salle();
        $form = $this->createForm(SalleType::class, $salle);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($salle);
            $em->flush();

            $this->addFlash('success', 'Salle ajoutée avec succès.');

            return $this->redirectToRoute('admin_salle_index');
        }

        return $this->render('admin/salle/form.html.twig', [
            'form' => $form,
            'salle' => $salle,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_salle_edit')]
    public function edit(Salle $salle, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SalleType::class, $salle);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Salle modifiée avec succès.');

            return $this->redirectToRoute('admin_salle_index');
        }

        return $this->render('admin/salle/form.html.twig', [
            'form' => $form,
            'salle' => $salle,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_salle_delete', methods: ['POST'])]
    public function delete(Salle $salle, Request $request, EntityManagerInterface $em, SoutenanceRepository $soutenanceRepository): Response
    {
        if ($this->isCsrfTokenValid('delete-salle-'.$salle->getId(), $request->request->get('_token'))) {
            $soutenancesEnConflit = $soutenanceRepository->createQueryBuilder('s')
                ->andWhere('s.salle = :salle')
                ->setParameter('salle', $salle)
                ->getQuery()
                ->getResult();

            if (count($soutenancesEnConflit) > 0) {
                $this->addFlash('error', 'Impossible de supprimer cette salle : des soutenances y sont programmées.');

                return $this->redirectToRoute('admin_salle_index');
            }

            $em->remove($salle);
            $em->flush();
            $this->addFlash('success', 'Salle supprimée avec succès.');
        }

        return $this->redirectToRoute('admin_salle_index');
    }
}
