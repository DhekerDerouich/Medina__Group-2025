<?php

namespace App\Controller;

use App\Repository\StagiairesRepository;
use App\Repository\StagesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard_admin')]
    public function index(StagiairesRepository $stagiairesRepo, StagesRepository $stagesRepo): Response
{
    $totalStagiaires = $stagiairesRepo->count([]);
    $stagiairesActifs = $stagiairesRepo->count(['status' => 'actif']);
    $totalStages = $stagesRepo->count([]);
    
    $dernierStagiaire = $stagiairesRepo->findLatest();
    
    return $this->render('dashboard/index.html.twig', [
        'totalStagiaires' => $totalStagiaires,
        'stagiairesActifs' => $stagiairesActifs,
        'totalStages' => $totalStages,
        'dernierStagiaireNom' => $dernierStagiaire ? $dernierStagiaire->getNom() : 'Aucun',
        'dernierStagiaireDate' => $dernierStagiaire ? $dernierStagiaire->getDateCreation()->format('d/m/Y') : '-',
        'stagiaires' => $stagiairesRepo->findAll() // Si votre template utilise cette variable
    ]);
}
}