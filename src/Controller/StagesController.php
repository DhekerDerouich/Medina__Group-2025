<?php

namespace App\Controller;

use App\Entity\Stages;
use App\Form\StagesType;
use App\Repository\StagesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/stages')]
final class StagesController extends AbstractController
{
    #[Route(name: 'app_stages_index', methods: ['GET'])]
    public function index(StagesRepository $stagesRepository): Response
    {
        return $this->render('stages/index.html.twig', [
            'stages' => $stagesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_stages_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $stage = new Stages();
        $form = $this->createForm(StagesType::class, $stage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($stage);
            $entityManager->flush();
            $this->addFlash('success', 'Stage créé avec succès.');

            return $this->redirectToRoute('app_stages_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stages/new.html.twig', [
            'stage' => $stage,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_stages_show', methods: ['GET'])]
    public function show(Stages $stage): Response
    {
        return $this->render('stages/show.html.twig', [
            'stage' => $stage,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_stages_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Stages $stage, EntityManagerInterface $entityManager): Response
    {
        $originalStagiaire = $stage->getStagiaire(); // Store original stagiaire
        $form = $this->createForm(StagesType::class, $stage);
        $form->handleRequest($request);

        $stagiaireHasStage = false;
        if ($form->isSubmitted() && $form->isValid()) {
            $newStagiaire = $form->get('stagiaire')->getData();

            // Check if the new stagiaire already has a stage
            if ($newStagiaire && $newStagiaire !== $originalStagiaire) {
                $existingStage = $newStagiaire->getStage();
                if ($existingStage && $existingStage->getId() !== $stage->getId()) {
                    $stagiaireHasStage = true;
                }
            }

            if (!$stagiaireHasStage) {
                $entityManager->flush();
                $this->addFlash('success', 'Stage modifié avec succès.');
                return $this->redirectToRoute('app_stages_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('stages/edit.html.twig', [
            'stage' => $stage,
            'form' => $form,
            'stagiaire_has_stage' => $stagiaireHasStage,
        ]);
    }

    #[Route('/{id}', name: 'app_stages_delete', methods: ['POST'])]
    public function delete(Request $request, Stages $stage, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $stage->getId(), $request->getPayload()->getString('_token'))) {
            // Dissociate the associated stagiaire before deleting the stage
            if ($stage->getStagiaire()) {
                $stagiaire = $stage->getStagiaire();
                $stagiaire->setStage(null);
                $stage->setStagiaire(null);
                $entityManager->persist($stagiaire);
            }

            $entityManager->remove($stage);
            $entityManager->flush();
            $this->addFlash('success', 'Stage supprimé avec succès.');
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_stages_index', [], Response::HTTP_SEE_OTHER);
    }
}