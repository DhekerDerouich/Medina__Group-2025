<?php

namespace App\Controller;

use App\Entity\Evaluation;
use App\Form\EvaluationType;
use App\Repository\EvaluationRepository;
use App\Repository\StagiairesRepository;
use App\Repository\StagesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/evaluation')]
final class EvaluationController extends AbstractController
{
    #[Route(name: 'app_evaluation_index', methods: ['GET'])]
    public function index(EvaluationRepository $evaluationRepository): Response
    {
        return $this->render('evaluation/index.html.twig', [
            'evaluations' => $evaluationRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_evaluation_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EvaluationRepository $evaluationRepository,
        StagiairesRepository $stagiairesRepository,
        StagesRepository $stagesRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $evaluation = new Evaluation();
        $form = $this->createForm(EvaluationType::class, $evaluation);
        $form->handleRequest($request);

        $stagiaireId = $request->query->get('stagiaire_id');
        if (!$stagiaireId) {
            throw $this->createNotFoundException('Stagiaire ID is required.');
        }

        $stagiaire = $stagiairesRepository->find($stagiaireId);
        if (!$stagiaire) {
            throw $this->createNotFoundException('Stagiaire not found.');
        }

        $existingEvaluation = $evaluationRepository->findOneBy(['stagiaire' => $stagiaire]);
        if ($existingEvaluation) {
            return $this->redirectToRoute('app_evaluation_edit', ['id' => $existingEvaluation->getId()]);
        }

        $evaluation->setStagiaire($stagiaire);

        $stage = $stagiaire->getStage();
        if (!$stage) {
            $stage = $stagesRepository->findOneBy([], ['id' => 'DESC']);
            if (!$stage) {
                throw $this->createNotFoundException('Aucun stage disponible. Créez un stage d\'abord.');
            }
        }
        $evaluation->setStage($stage);

        if ($form->isSubmitted() && $form->isValid()) {
            // Calculate note with null handling
            $total = ($evaluation->getPonctualite() ?? 0) + ($evaluation->getMotivation() ?? 0) + ($evaluation->getCapacite() ?? 0) +
                ($evaluation->getAutonomie() ?? 0) + ($evaluation->getCompetence() ?? 0) + ($evaluation->getEquipe() ?? 0) +
                ($evaluation->getQualite() ?? 0);
            $average = $total > 0 ? $total / 7 : 0; // Avoid division by zero
            $note = $average > 0 ? ($average / 5) * 20 : null; // Only set note if average is valid
            $stagiaire->setNote($note);
            $stagiaire->setEvaluation($evaluation);

            $entityManager->persist($evaluation);
            $entityManager->persist($stagiaire);
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluation_index');
        }

        return $this->render('evaluation/new.html.twig', [
            'evaluation' => $evaluation,
            'form' => $form,
            'stagiaire' => $stagiaire,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_evaluation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Evaluation $evaluation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EvaluationType::class, $evaluation);
        $form->handleRequest($request);

        $stagiaire = $evaluation->getStagiaire();
        if (!$stagiaire) {
            throw $this->createNotFoundException('Stagiaire not found for this evaluation.');
        }

        if ($form->isSubmitted() && $form->isValid()) {
            // Calculate note with null handling
            $total = ($evaluation->getPonctualite() ?? 0) + ($evaluation->getMotivation() ?? 0) + ($evaluation->getCapacite() ?? 0) +
                ($evaluation->getAutonomie() ?? 0) + ($evaluation->getCompetence() ?? 0) + ($evaluation->getEquipe() ?? 0) +
                ($evaluation->getQualite() ?? 0);
            $average = $total > 0 ? $total / 7 : 0; // Avoid division by zero
            $note = $average > 0 ? ($average / 5) * 20 : null; // Only set note if average is valid
            $stagiaire->setNote($note);
            $stagiaire->setEvaluation($evaluation);

            $entityManager->persist($evaluation);
            $entityManager->persist($stagiaire);
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluation_index');
        }

        return $this->render('evaluation/edit.html.twig', [
            'evaluation' => $evaluation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evaluation_delete', methods: ['POST'])]
    public function delete(Request $request, Evaluation $evaluation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $evaluation->getId(), $request->request->get('_token'))) {
            $stagiaire = $evaluation->getStagiaire();
            if ($stagiaire) {
                $stagiaire->setNote(null); // Reset note to null when evaluation is deleted
                $stagiaire->setEvaluation(null); // Clear the inverse side
                $entityManager->persist($stagiaire);
            }

            $entityManager->remove($evaluation);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_evaluation_index');
    }
    #[Route('/{id}', name: 'app_evaluation_show', methods: ['GET'])]
    public function show(Evaluation $evaluation): Response
    {
        return $this->render('evaluation/show.html.twig', [
            'evaluation' => $evaluation,
        ]);
    }
}