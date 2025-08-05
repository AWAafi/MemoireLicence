<?php

namespace App\Controller;


use App\Entity\Patient;
use App\Form\PatientType;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class PatientController extends AbstractController
{
    #[Route('/patient', name: 'app_patient')]
    public function index( PatientRepository $patientRepository): Response
    {
        $patients =$patientRepository->findAll();
        return $this->render('patient/index.html.twig', [
            'patients' => $patients,
        ]);
    }
    #[Route('/patient/{id}/edit', name: 'patient.edit')]
    public function edit(Patient $patient, Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $form = $this->createForm(PatientType::class,$patient);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->flush();
            return $this->redirectToRoute('patient.read');
        }

        return $this->render('patient/edit.html.twig', [
            'form' => $form,
            'patient' => $patient,
        ]);
    }

    #[Route('/patient/add', name: 'patient.add')]
    public function add(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $patient = new Patient();
        $form = $this->createForm(PatientType::class,$patient);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
            $entityManagerInterface->persist($patient);
            $entityManagerInterface->flush();
            $this->addFlash('success', 'Patient enregistré avec succès');
            return $this->redirectToRoute('patient.read');
        }

        return $this->render('patient/add.html.twig', [
            'form' => $form,
            'patient' => $patient,
        ]);
    }

    #[Route('/patient/{id}/delete', name: 'patient.delete')]
    public function delete(Patient $patient, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($patient);
        $entityManager->flush();
        
        $this->addFlash('success', 'patient supprimé avec succès');

        return $this->redirectToRoute('patient.read'); // Remplacez 'app_cours' par le nom de la route vers la liste des cours.
    }
    
    #[Route('/patient/read', name: 'patient.read')]
    public function read(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        // Récupérer la liste de tous les medecins depuis la base de données
        $patients = $entityManagerInterface->getRepository(Patient::class)->findAll();

        // Retourner la vue Twig avec la liste medecins
        return $this->render('patient/read.html.twig', [
            
            'patients' => $patients,
        ]);
    }
    #[Route('/patient/search', name: 'patient.search')]
public function search(Request $request, PatientRepository $patientRepository): Response
{
    // Récupérer le terme de recherche depuis la requête
    $searchTerm = $request->query->get('q');

    // Si aucun terme de recherche n'est fourni, rediriger vers la page principale des clients
    if (!$searchTerm) {
        return $this->redirectToRoute('patient.read');
    }

    // Utiliser le repository pour rechercher les clients correspondants au terme de recherche
    $patients = $patientRepository->findBySearchTerm($searchTerm);

    // Retourner la vue Twig avec les résultats de la recherche
    return $this->render('patient/search.html.twig', [
        'patients' => $patients,
        'searchTerm' => $searchTerm,
    ]);
}
}
