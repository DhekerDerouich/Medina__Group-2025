<?php

namespace App\Controller;

use App\Entity\Stagiaires;
use App\Form\StagiairesType;
use App\Repository\StagiairesRepository;
use App\Repository\EvaluationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/stagiaires')]
class StagiairesController extends AbstractController
{
    #[Route('/', name: 'app_stagiaires_index', methods: ['GET'])]
    public function index(StagiairesRepository $stagiairesRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $stagiairesRepository->createQueryBuilder('s')
            ->orderBy('s.dateCreation', 'DESC')
            ->getQuery();

        $stagiaires = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10 // Items per page
        );

        return $this->render('stagiaires/index.html.twig', [
            'stagiaires' => $stagiaires,
        ]);
    }

    #[Route('/new', name: 'app_stagiaires_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $stagiaire = new Stagiaires();
        $form = $this->createForm(StagiairesType::class, $stagiaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($stagiaire);
            $entityManager->flush();

            $this->addFlash('success', 'Stagiaire créé avec succès.');

            return $this->redirectToRoute('app_stagiaires_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stagiaires/new.html.twig', [
            'stagiaire' => $stagiaire,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_stagiaires_show', methods: ['GET'])]
    public function show(Stagiaires $stagiaire): Response
    {
        return $this->render('stagiaires/show.html.twig', [
            'stagiaire' => $stagiaire,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_stagiaires_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Stagiaires $stagiaire, EntityManagerInterface $entityManager): Response
    {
        $originalStage = $stagiaire->getStage();
        $form = $this->createForm(StagiairesType::class, $stagiaire);
        $form->handleRequest($request);

        $stageHasStagiaire = false;
        if ($form->isSubmitted() && $form->isValid()) {
            $newStage = $form->get('stage')->getData();

            if ($newStage && $newStage !== $originalStage) {
                $existingStagiaire = $newStage->getStagiaire();
                if ($existingStagiaire && $existingStagiaire->getId() !== $stagiaire->getId()) {
                    $stageHasStagiaire = true;
                    $newStage->setStagiaire(null);
                    $entityManager->persist($newStage);
                }
            }

            if (!$stageHasStagiaire) {
                if ($originalStage && $newStage !== $originalStage) {
                    $originalStage->setStagiaire(null);
                    $entityManager->persist($originalStage);
                }
                $stagiaire->setStage($newStage);
                $entityManager->flush();
                $this->addFlash('success', 'Stagiaire modifié avec succès.');
                return $this->redirectToRoute('app_stagiaires_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('stagiaires/edit.html.twig', [
            'stagiaire' => $stagiaire,
            'form' => $form,
            'stage_has_stagiaire' => $stageHasStagiaire,
        ]);
    }

    #[Route('/{id}', name: 'app_stagiaires_delete', methods: ['POST'])]
    public function delete(Request $request, Stagiaires $stagiaire, EntityManagerInterface $entityManager, EvaluationRepository $evaluationRepository): Response
    {
        if ($this->isCsrfTokenValid('delete' . $stagiaire->getId(), $request->request->get('_token'))) {
            $evaluations = $evaluationRepository->findBy(['stagiaire' => $stagiaire]);
            foreach ($evaluations as $evaluation) {
                $entityManager->remove($evaluation);
            }

            if ($stagiaire->getStage()) {
                $stage = $stagiaire->getStage();
                $stage->setStagiaire(null);
                $stagiaire->setStage(null);
                $entityManager->persist($stage);
            }

            foreach ($stagiaire->getLivrables() as $livrable) {
                $livrable->setStagiaire(null);
                $entityManager->persist($livrable);
            }

            $entityManager->remove($stagiaire);
            $entityManager->flush();

            $this->addFlash('success', 'Stagiaire supprimé avec succès.');
        } else {
            $this->addFlash('error', 'Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_stagiaires_index', [], Response::HTTP_SEE_OTHER);
    }
}