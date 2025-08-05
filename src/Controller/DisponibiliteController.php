<?php

namespace App\Controller;


use App\Entity\Disponibilite;
use App\Form\DisponibiliteType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\DisponibiliteRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class DisponibiliteController extends AbstractController
{
    #[Route('/disponibilite', name: 'app_disponibilite')]
    public function index( DisponibiliteRepository $disponibiliteRepository): Response
    {
        $disponibilites =$disponibiliteRepository->findAll();
        return $this->render('disponibilite/index.html.twig', [
            'disponibilites' => $disponibilites,
        ]);
    }
    #[Route('/disponibilite/{id}/edit', name: 'disponibilite.edit')]
    public function edit(Disponibilite  $disponibilite, Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $form = $this->createForm(DisponibiliteType::class,$disponibilite);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->flush();
            return $this->redirectToRoute('disponibilite.read');
        }

        return $this->render('disponibilite/edit.html.twig', [
            'form' => $form,
            'disponibilite' => $disponibilite,
        ]);
    }

    #[Route('/disponibilite/add', name: 'disponibilite.add')]
    public function add(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $disponibilite = new Disponibilite();
        $form = $this->createForm(DisponibiliteType::class,$disponibilite);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->persist($disponibilite);
            $entityManagerInterface->flush();
            $this->addFlash('success', 'Medecin enregistré avec succès');
            return $this->redirectToRoute('disponibilite.read');
        }

        return $this->render('disponibilite/add.html.twig', [
            'form' => $form,
            'disponibilite' => $disponibilite,
        ]);
    }

    #[Route('/disponibilite/{id}/delete', name: 'disponibilite.delete')]
    public function delete(Disponibilite $disponibilite, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($disponibilite);
        $entityManager->flush();
        
        $this->addFlash('success', 'disponibilite supprimé avec succès');

        return $this->redirectToRoute('disponibilite.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    
    #[Route('/disponibilite/read', name: 'disponibilite.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $disponibilites = $entityManagerInterface->getRepository(Disponibilite::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('disponibilite/read.html.twig', [
            
            'disponibilites' => $disponibilites,
        ]);
    }
    #[Route('/disponibilite/search', name: 'disponibilite.search')]
public function search(Request $request, DisponibiliteRepository $disponibiliteRepository): Response
{
    // Récupérer le terme de recherche depuis la requête
    $searchTerm = $request->query->get('q');

    // Si aucun terme de recherche n'est fourni, rediriger vers la page principale des clients
    if (!$searchTerm) {
        return $this->redirectToRoute('disponibilite.read');
    }

    // Utiliser le repository pour rechercher les clients correspondants au terme de recherche
    $disponibilites = $disponibiliteRepository->findBySearchTerm($searchTerm);

    // Retourner la vue Twig avec les résultats de la recherche
    return $this->render('disponibilite/search.html.twig', [
        'disponibilites' => $disponibilites,
        'searchTerm' => $searchTerm,
    ]);
}
}
