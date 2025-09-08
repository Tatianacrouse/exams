<?php

namespace App\Controller;

use App\Entity\Intervention;
use App\Repository\InterventionRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class InterventionController extends AbstractController
{
    private $technicians = [
        'Jean Dupont' => 'Jean Dupont',
        'Marie Martin' => 'Marie Martin',
        'Pierre Durand' => 'Pierre Durand',
        'Sophie Bernard' => 'Sophie Bernard'
    ];

    private $statuses = [
        'En attente' => 'en_attente',
        'En cours' => 'en_cours',
        'Terminée' => 'terminee',
        'Annulée' => 'annulee'
    ];

    #[Route('/', name: 'app_intervention_index', methods: ['GET'])]
    public function index(Request $request, InterventionRepository $interventionRepository): Response
    {
        $technician = $request->query->get('technician');
        $status = $request->query->get('status');

        $interventions = $interventionRepository->findByFilters($technician, $status);

        return $this->render('intervention/index.html.twig', [
            'interventions' => $interventions,
            'technicians' => $this->technicians,
            'statuses' => $this->statuses,
            'selectedTechnician' => $technician,
            'selectedStatus' => $status,
        ]);
    }

    #[Route('/new', name: 'app_intervention_new', methods: ['GET', 'POST'])]
    public function new(Request $request, InterventionRepository $interventionRepository, ValidatorInterface $validator): Response
    {
        $intervention = new Intervention();
        
        if ($request->isMethod('POST')) {
            // Récupération et nettoyage des données du formulaire
            $formData = $request->request->all();
            
            try {
                // Traitement de la date d'intervention
                $interventionDateTime = null;
                if (!empty($formData['intervention_date'])) {
                    $interventionDateTime = DateTime::createFromFormat('Y-m-d\TH:i', $formData['intervention_date']);
                    if (!$interventionDateTime) {
                        $this->addFlash('error', 'Le format de la date d\'intervention est invalide.');
                    }
                }
                
                // Mise à jour de l'entité avec les données du formulaire
                $intervention
                    ->setClientFirstName(trim($formData['client_first_name'] ?? ''))
                    ->setClientLastName(trim($formData['client_name'] ?? ''))
                    ->setClientAddress(trim($formData['client_address'] ?? ''))
                    ->setClientPhone(preg_replace('/[^0-9]/', '', $formData['client_phone'] ?? ''))
                    ->setClientEmail(trim($formData['client_email'] ?? ''))
                    ->setDescription(trim($formData['description'] ?? ''))
                    ->setInterventionDate($interventionDateTime)
                    ->setStatus('en_attente')
                    ->setTechnician($formData['technician'] ?? null);

                // Validation des données
                $errors = $validator->validate($intervention);
                
                if (count($errors) > 0) {
                    foreach ($errors as $error) {
                        $this->addFlash('error', $error->getMessage());
                    }
                } else {
                    // Génération de la référence avant la sauvegarde
                    if (empty($intervention->getReference())) {
                        $intervention->setReference('INT-' . strtoupper(substr(uniqid(), -8)));
                    }
                    
                    $interventionRepository->save($intervention, true);
                    $this->addFlash('success', 'La demande d\'intervention a été enregistrée avec succès.');
                    
                    // Redirection vers la page de détail après sauvegarde réussie
                    return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
                }
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'enregistrement de l\'intervention.');
                // En environnement de développement, afficher plus de détails sur l'erreur
                if ($this->getParameter('kernel.environment') === 'dev') {
                    $this->addFlash('error', 'Détails: ' . $e->getMessage());
                }
            }
        }

        return $this->render('intervention/new.html.twig', [
            'technicians' => $this->technicians,
            'intervention' => $intervention,
            'form_data' => $request->request->all() // Pour pré-remplir le formulaire en cas d'erreur
        ]);
    }

    #[Route('/{id}', name: 'app_intervention_show', methods: ['GET'])]
    public function show(Intervention $intervention): Response
    {
        return $this->render('intervention/show.html.twig', [
            'intervention' => $intervention,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_intervention_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Intervention $intervention, InterventionRepository $interventionRepository, ValidatorInterface $validator): Response
    {
        if ($request->isMethod('POST')) {
            // Récupération et nettoyage des données du formulaire
            $formData = $request->request->all();
            
            try {
                // Traitement de la date d'intervention
                if (!empty($formData['intervention_date'])) {
                    $interventionDateTime = DateTime::createFromFormat('Y-m-d\TH:i', $formData['intervention_date']);
                    if ($interventionDateTime) {
                        $intervention->setInterventionDate($interventionDateTime);
                    } else {
                        $this->addFlash('error', 'Le format de la date d\'intervention est invalide.');
                    }
                }
                
                // Mise à jour de l'entité avec les données du formulaire
                $intervention
                    ->setClientFirstName(trim($formData['client_first_name'] ?? ''))
                    ->setClientLastName(trim($formData['client_name'] ?? ''))
                    ->setClientAddress(trim($formData['client_address'] ?? ''))
                    ->setClientPhone(preg_replace('/[^0-9]/', '', $formData['client_phone'] ?? ''))
                    ->setClientEmail(trim($formData['client_email'] ?? ''))
                    ->setDescription(trim($formData['description'] ?? ''))
                    ->setTechnician($formData['technician'] ?? null);

                // Validation des données
                $errors = $validator->validate($intervention);
                
                if (count($errors) > 0) {
                    foreach ($errors as $error) {
                        $this->addFlash('error', $error->getMessage());
                    }
                } else {
                    $interventionRepository->save($intervention, true);
                    $this->addFlash('success', 'L\'intervention a été mise à jour avec succès.');
                    
                    // Redirection vers la page de détail après mise à jour réussie
                    return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
                }
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour de l\'intervention.');
                // En environnement de développement, afficher plus de détails sur l'erreur
                if ($this->getParameter('kernel.environment') === 'dev') {
                    $this->addFlash('error', 'Détails: ' . $e->getMessage());
                }
            }
        }

        return $this->render('intervention/edit.html.twig', [
            'intervention' => $intervention,
            'technicians' => $this->technicians,
            'form_data' => $request->request->all() // Pour pré-remplir le formulaire en cas d'erreur
        ]);
    }

    #[Route('/{id}/status/{status}', name: 'app_intervention_update_status', methods: ['POST'])]
    public function updateStatus(
        Request $request, 
        Intervention $intervention, 
        string $status, 
        InterventionRepository $interventionRepository,
        ValidatorInterface $validator
    ): Response {
        // Vérifier si le jeton CSRF est valide
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('update-status' . $intervention->getId(), $submittedToken)) {
            $this->addFlash('error', 'Jeton de sécurité invalide.');
            return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
        }
        
        // Vérifier que le statut est valide
        if (!in_array($status, array_values($this->statuses))) {
            $this->addFlash('error', 'Statut invalide.');
            return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
        }

        // Vérifier les transitions de statut autorisées
        $currentStatus = $intervention->getStatus();
        $allowedTransitions = [
            'en_attente' => ['en_cours', 'annulee'],
            'en_cours' => ['terminee', 'annulee'],
            'terminee' => [],
            'annulee' => []
        ];

        if (in_array($status, $allowedTransitions[$currentStatus] ?? [])) {
            $oldStatus = $intervention->getStatus();
            $intervention->setStatus($status);
            
            // Validation avant sauvegarde
            $errors = $validator->validate($intervention);
            
            if (count($errors) === 0) {
                // Vérification supplémentaire pour l'email si le statut passe à 'terminee'
                if ($status === 'terminee' && empty($intervention->getClientEmail())) {
                    $this->addFlash('warning', 'Un email est requis pour marquer une intervention comme terminée.');
                    return $this->redirectToRoute('app_intervention_edit', ['id' => $intervention->getId()]);
                }
                
                $interventionRepository->save($intervention, true);
                
                // Journalisation du changement de statut
                $statusLabels = array_flip($this->statuses);
                $this->addFlash('success', sprintf(
                    'Le statut est passé de "%s" à "%s".',
                    $statusLabels[$oldStatus] ?? $oldStatus,
                    $statusLabels[$status] ?? $status
                ));
                
                // Si l'intervention est annulée, on peut ajouter un message spécifique
                if ($status === 'annulee') {
                    $this->addFlash('info', 'L\'intervention a été annulée.');
                }
            } else {
                foreach ($errors as $error) {
                    $this->addFlash('error', $error->getMessage());
                }
            }
        } else {
            $this->addFlash('error', 'Transition de statut non autorisée.');
        }

        return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
    }

    #[Route('/{id}/print', name: 'app_intervention_print', methods: ['GET'])]
    public function print(Intervention $intervention): Response
    {
        return $this->render('intervention/print.html.twig', [
            'intervention' => $intervention,
        ]);
    }
}
