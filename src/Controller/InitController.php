<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class InitController extends AbstractController
{
    #[Route('/init', name: 'app_init')]
    public function index(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hasher le mot de passe avant de le définir
            $hashedPassword = $passwordHasher->hashPassword($user, $user->getPassword());
            $user->setPassword($hashedPassword);

            // Définissez les rôles comme un tableau si nécessaire
            // $user->setRoles(['ROLE_USER']);

            $entityManager->persist($user);
            $entityManager->flush();

            // Redirigez vers la page de connexion après l'ajout de l'utilisateur
            return $this->redirectToRoute('app_login');
        }

        return $this->render('init/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
        
    #[Route('/init/read', name: 'init.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $users = $entityManagerInterface->getRepository(User::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('init/read.html.twig', [
            
            'users' => $users,
        ]);
    }
    #[Route('/init/{id}/edit', name: 'init.edit')]
    public function edit(User $user, Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $users = $entityManagerInterface->getRepository(User::class)->findAll();
        $form = $this->createForm(UserType::class,$user);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->flush();
            return $this->redirectToRoute('init.read');
        }

        return $this->render('/init/edit.html.twig', [
            'form' => $form,
            'users' => $users,
        ]);
    }
    #[Route('/init/{id}/delete', name: 'init.delete')]
    public function delete(User $user, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($user);
        $entityManager->flush();
        
        $this->addFlash('success', 'patient supprimé avec succès');

        return $this->redirectToRoute('init.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    #[Route('/init/search', name: 'init.search')]
public function search(Request $request, UserRepository $userRepository): Response
{
    // Récupérer le terme de recherche depuis la requête
    $searchTerm = $request->query->get('q');

    // Si aucun terme de recherche n'est fourni, rediriger vers la page principale des clients
    if (!$searchTerm) {
        return $this->redirectToRoute('init.read');
    }

    // Utiliser le repository pour rechercher les clients correspondants au terme de recherche
    $users = $userRepository->findBySearchTerm($searchTerm);

    // Retourner la vue Twig avec les résultats de la recherche
    return $this->render('init/search.html.twig', [
        'users' => $users,
        'searchTerm' => $searchTerm,
    ]);
}
}
