<?php

namespace App\Controller;

use App\Entity\Rendezvous;
use App\Form\RendezVousType;
use App\Repository\RendezvousRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class RendezvousController extends AbstractController
{
    #[Route('/rendezvous', name: 'app_rendezvous')]
    public function index(RendezvousRepository $rendezvousRepository): Response
    {
        $rendezvouss = $rendezvousRepository->findAll();
        return $this->render('rendezvous/index.html.twig', [
            'rendezvouss' => $rendezvouss,
        ]);
    }
    
    
    #[Route('/rendezvous/{id}/edit', name: 'rendezvous.edit')]
public function edit(Rendezvous $rendezvous, Request $request, EntityManagerInterface $entityManager): Response
{
    $form = $this->createForm(RendezVousType::class, $rendezvous);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Vérifier si le statut a été modifié à 'annule'
        if ($rendezvous->getStatut() == 'annule') {
            // Afficher une boîte de dialogue de confirmation
            $confirmation = $request->request->get('confirmation');
            if ($confirmation === 'oui') {
                // Traiter l'annulation du rendez-vous
                $entityManager->flush();
                return $this->redirectToRoute('rendezvous.read');
            } else {
                // Retourner à la vue avec un message d'erreur si la confirmation n'est pas donnée
                $this->addFlash('warning', 'Vous devez confirmer l\'annulation.');
            }
        } else {
            // Si le statut n'est pas 'annule', enregistrer directement
            $entityManager->flush();
            return $this->redirectToRoute('rendezvous.read');
        }
    }

    return $this->render('rendezvous/edit.html.twig', [
        'form' => $form->createView(),
        'rendezvous' => $rendezvous,
    ]);
}



    #[Route('/rendezvous/add', name: 'rendezvous.add')]
    public function add(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $rendezvous = new Rendezvous();
        $form = $this->createForm(RendezVousType::class,$rendezvous);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->persist($rendezvous);
            $entityManagerInterface->flush();
            $this->addFlash('success', 'Patient enregistré avec succès');
            return $this->redirectToRoute('rendezvous.read');
        }

        return $this->render('rendezvous/add.html.twig', [
            'form' => $form,
            'rendezvous' => $rendezvous,
        ]);
    }

    #[Route('/rendezvous/{id}/delete', name: 'rendezvous.delete')]
    public function delete(Rendezvous $rendezvous, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($rendezvous);
        $entityManager->flush();
        
        $this->addFlash('success', 'patient supprimé avec succès');

        return $this->redirectToRoute('rendezvous.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    
    #[Route('/rendezvous/read', name: 'rendezvous.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $rendezvouss = $entityManagerInterface->getRepository(Rendezvous::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('rendezvous/read.html.twig', [
            
            'rendezvouss' => $rendezvouss,
        ]);
    }
    #[Route('/rendezvous/search', name: 'rendezvous.search')]
public function search(Request $request, RendezvousRepository $rendezvousRepository): Response
{
    // Récupérer le terme de recherche depuis la requête
    $searchTerm = $request->query->get('q');

    // Si aucun terme de recherche n'est fourni, rediriger vers la page principale des clients
    if (!$searchTerm) {
        return $this->redirectToRoute('rendezvous.read');
    }

    // Utiliser le repository pour rechercher les clients correspondants au terme de recherche
    $rendezvouss = $rendezvousRepository->findBySearchTerm($searchTerm);

    // Retourner la vue Twig avec les résultats de la recherche
    return $this->render('rendezvous/search.html.twig', [
        'rendezvouss' => $rendezvouss,
        'searchTerm' => $searchTerm,
    ]);
}
}
