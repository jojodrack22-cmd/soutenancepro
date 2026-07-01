<?php

namespace App\Controller\Admin;

use App\Entity\Enseignant;
use App\Entity\User;
use App\Form\EnseignantType;
use App\Repository\EnseignantRepository;
use App\Repository\SoutenanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/enseignants')]
#[IsGranted('ROLE_ADMIN')]
class EnseignantController extends AbstractController
{
    #[Route('', name: 'admin_enseignant_index')]
    public function index(EnseignantRepository $enseignantRepository): Response
    {
        return $this->render('admin/enseignant/index.html.twig', [
            'enseignants' => $enseignantRepository->findAllOrdered(),
        ]);
    }

    #[Route('/nouveau', name: 'admin_enseignant_new')]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $enseignant = new Enseignant();
        $form = $this->createForm(EnseignantType::class, $enseignant, ['is_edit' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = new User();
            $user->setEmail($enseignant->getEmail());
            $user->setNom($enseignant->getNom());
            $user->setPrenom($enseignant->getPrenom());
            $user->setRoles(['ROLE_ENSEIGNANT']);
            $user->setPassword($passwordHasher->hashPassword($user, $form->get('plainPassword')->getData()));

            $enseignant->setUser($user);

            $em->persist($user);
            $em->persist($enseignant);
            $em->flush();

            $this->addFlash('success', 'Enseignant ajouté avec succès, un compte de connexion a été créé.');

            return $this->redirectToRoute('admin_enseignant_index');
        }

        return $this->render('admin/enseignant/form.html.twig', [
            'form' => $form,
            'enseignant' => $enseignant,
            'is_edit' => false,
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_enseignant_edit')]
    public function edit(Enseignant $enseignant, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $form = $this->createForm(EnseignantType::class, $enseignant, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $enseignant->getUser();

            if ($user) {
                $user->setEmail($enseignant->getEmail());
                $user->setNom($enseignant->getNom());
                $user->setPrenom($enseignant->getPrenom());

                $plainPassword = $form->get('plainPassword')->getData();
                if ($plainPassword) {
                    $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
                }
            }

            $em->flush();

            $this->addFlash('success', 'Enseignant modifié avec succès.');

            return $this->redirectToRoute('admin_enseignant_index');
        }

        return $this->render('admin/enseignant/form.html.twig', [
            'form' => $form,
            'enseignant' => $enseignant,
            'is_edit' => true,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_enseignant_delete', methods: ['POST'])]
    public function delete(Enseignant $enseignant, Request $request, EntityManagerInterface $em, SoutenanceRepository $soutenanceRepository): Response
    {
        if ($this->isCsrfTokenValid('delete-enseignant-'.$enseignant->getId(), $request->request->get('_token'))) {
            if (count($soutenanceRepository->findByEnseignant($enseignant)) > 0) {
                $this->addFlash('error', 'Impossible de supprimer cet enseignant : il est membre d\'un jury programmé.');

                return $this->redirectToRoute('admin_enseignant_index');
            }

            $user = $enseignant->getUser();
            $em->remove($enseignant);
            if ($user) {
                $em->remove($user);
            }
            $em->flush();
            $this->addFlash('success', 'Enseignant supprimé avec succès.');
        }

        return $this->redirectToRoute('admin_enseignant_index');
    }
}
