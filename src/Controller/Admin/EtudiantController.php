<?php

namespace App\Controller\Admin;

use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/etudiants')]
#[IsGranted('ROLE_ADMIN')]
class EtudiantController extends AbstractController
{
    #[Route('', name: 'admin_etudiant_index')]
    public function index(Request $request, EtudiantRepository $etudiantRepository): Response
    {
        $recherche = $request->query->get('recherche');

        return $this->render('admin/etudiant/index.html.twig', [
            'etudiants' => $etudiantRepository->searchByNom($recherche),
            'recherche' => $recherche,
        ]);
    }

    #[Route('/nouveau', name: 'admin_etudiant_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $etudiant = new Etudiant();
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($etudiant);
            $em->flush();

            $this->addFlash('success', 'Étudiant ajouté avec succès.');

            return $this->redirectToRoute('admin_etudiant_index');
        }

        return $this->render('admin/etudiant/form.html.twig', [
            'form' => $form,
            'etudiant' => $etudiant,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_etudiant_edit')]
    public function edit(Etudiant $etudiant, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Étudiant modifié avec succès.');

            return $this->redirectToRoute('admin_etudiant_index');
        }

        return $this->render('admin/etudiant/form.html.twig', [
            'form' => $form,
            'etudiant' => $etudiant,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_etudiant_delete', methods: ['POST'])]
    public function delete(Etudiant $etudiant, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-etudiant-'.$etudiant->getId(), $request->request->get('_token'))) {
            $em->remove($etudiant);
            $em->flush();
            $this->addFlash('success', 'Étudiant supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_etudiant_index');
    }
}
