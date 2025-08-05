<?php

namespace App\Controller;

use App\Entity\DossierMedical;
use App\Form\DossierMedicalType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\DossierMedicalRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class DossierMedicalController extends AbstractController
{
    
    #[Route('/dossier/medical', name: 'app_dossier_medical')]
    public function index( DossierMedicalRepository $dossierMedicalRepository): Response
    {
        $dossierMedicals =$dossierMedicalRepository->findAll();
        return $this->render('/dossier/medical/index.html.twig', [
            'dossierMedicals' => $dossierMedicals,
        ]);
    }
    #[Route('/dossier/medical/{id}/edit', name: 'dossier_medical.edit')]
    public function edit(DossierMedical  $dossierMedical, Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $form = $this->createForm(DossierMedicalType::class,$dossierMedical);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->flush();
            return $this->redirectToRoute('dossier_medical.read');
        }

        return $this->render('/dossier_medical/edit.html.twig', [
            'form' => $form,
            'dossierMedical' => $dossierMedical,
        ]);
    }

    #[Route('/dossier/medical/add', name: 'dossier_medical.add')]
    public function add(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $dossierMedical = new DossierMedical();
        $form = $this->createForm(DossierMedicalType::class,$dossierMedical);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->persist($dossierMedical);
            $entityManagerInterface->flush();
            $this->addFlash('success', 'Medecin enregistré avec succès');
            return $this->redirectToRoute('dossier_medical.read');
        }

        return $this->render('/dossier_medical/add.html.twig', [
            'form' => $form,
            'dossierMedical' => $dossierMedical,
        ]);
    }

    #[Route('/dossier/medical/{id}/delete', name: 'dossier_medical.delete')]
    public function delete(DossierMedical $dossierMedical, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($dossierMedical);
        $entityManager->flush();
        
        $this->addFlash('success', 'medecin supprimé avec succès');

        return $this->redirectToRoute('dossier_medical.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    
    #[Route('/dossier/medical/read', name: 'dossier_medical.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $dossierMedicals = $entityManagerInterface->getRepository(DossierMedical::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('/dossier_medical/read.html.twig', [
            
            'dossierMedicals' => $dossierMedicals,
        ]);
    }
    #[Route('/dossier/medical/search', name: 'dossier_medical.search')]
public function search(Request $request, DossierMedicalRepository $dossierMedicalRepository): Response
{
    // Récupérer le terme de recherche depuis la requête
    $searchTerm = $request->query->get('q');

    // Si aucun terme de recherche n'est fourni, rediriger vers la page principale des clients
    if (!$searchTerm) {
        return $this->redirectToRoute('dossier_medical.read');
    }

    // Utiliser le repository pour rechercher les clients correspondants au terme de recherche
    $dossierMedicals = $dossierMedicalRepository->findBySearchTerm($searchTerm);

    // Retourner la vue Twig avec les résultats de la recherche
    return $this->render('/dossier_medical/search.html.twig', [
        'dossierMedicals' => $dossierMedicals,
        'searchTerm' => $searchTerm,
    ]);
}
}
