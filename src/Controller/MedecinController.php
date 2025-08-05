<?php

namespace App\Controller;

use App\Entity\Medecin;
use App\Form\MedecinType;
use App\Repository\MedecinRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class MedecinController extends AbstractController
{
    #[Route('/medecin', name: 'app_medecin')]
    public function index( MedecinRepository $medecinRepository): Response
    {
        $medecins =$medecinRepository->findAll();
        return $this->render('medecin/index.html.twig', [
            'medecins' => $medecins,
        ]);
    }
    #[Route('/medecin/{id}/edit', name: 'medecin.edit')]
    public function edit(Medecin  $medecin, Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $form = $this->createForm(MedecinType::class,$medecin);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->flush();
            return $this->redirectToRoute('medecin.read');
        }

        return $this->render('medecin/edit.html.twig', [
            'form' => $form,
            'medecin' => $medecin,
        ]);
    }

    #[Route('/medecin/add', name: 'medecin.add')]
    public function add(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $medecin = new Medecin();
        $form = $this->createForm(MedecinType::class,$medecin);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->persist($medecin);
            $entityManagerInterface->flush();
            $this->addFlash('success', 'Medecin enregistré avec succès');
            return $this->redirectToRoute('medecin.read');
        }

        return $this->render('medecin/add.html.twig', [
            'form' => $form,
            'medecin' => $medecin,
        ]);
    }

    #[Route('/medecin/{id}/delete', name: 'medecin.delete')]
    public function delete(Medecin $medecin, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($medecin);
        $entityManager->flush();
        
        $this->addFlash('success', 'medecin supprimé avec succès');

        return $this->redirectToRoute('medecin.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    
    #[Route('/medecin/read', name: 'medecin.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $medecins = $entityManagerInterface->getRepository(Medecin::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('medecin/read.html.twig', [
            
            'medecins' => $medecins,
        ]);
    }
    #[Route('/medecin/search', name: 'medecin.search')]
    public function search(Request $request, MedecinRepository $medecinRepository): Response
    {
        // Récupérer le terme de recherche depuis la requête
        $searchTerm = $request->query->get('q');

        
        // Utiliser le repository pour rechercher les médecins correspondants au terme de recherche
        $medecins = $medecinRepository->findBySearchTerm($searchTerm);
        $events=[];
        foreach ($medecins as $medecin) {
            $disponibilites = $medecin->getDisponibilites();
            if ($disponibilites) {
                foreach ($disponibilites as $disponibilite) {
                    $joursDisponible = $disponibilite->getJoursDisponible();
                    if (is_array($joursDisponible)) {
                        foreach ($joursDisponible as $jour) {
                            if ($disponibilite->getHeureDebut() && $disponibilite->getHeureFin()) {
                                $events[] = [
                                    'title' => $medecin->getNom() . ' ' . $medecin->getPrenom(),
                                    'start' => $jour . 'T' . $disponibilite->getHeureDebut()->format('H:i:s'),
                                    'end' => $jour . 'T' . $disponibilite->getHeureFin()->format('H:i:s'),
                                    'medecinId' => $medecin->getId(),
                                    'specialite' => $medecin->getSpecialite(),
                                    'heureDebut' => $disponibilite->getHeureDebut()->format('H:i'),
                                    'heureFin' => $disponibilite->getHeureFin()->format('H:i')
                                ];
                            }
                        }
                    }
                }
            }
        }
        // Retourner la vue Twig avec les résultats de la recherche et les événements pour FullCalendar
        return $this->render('medecin/search.html.twig', [
            'medecins' => $medecins,
            'searchTerm' => $searchTerm,
            'events' => $events
        ]);
    }
}
