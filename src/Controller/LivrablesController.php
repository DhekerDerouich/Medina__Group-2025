<?php

namespace App\Controller;

use App\Entity\Livrables;
use App\Form\LivrablesType;
use App\Repository\LivrablesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/livrables')]
final class LivrablesController extends AbstractController
{
    #[Route(name: 'app_livrables_index', methods: ['GET'])]
    public function index(LivrablesRepository $livrablesRepository): Response
    {
        return $this->render('livrables/index.html.twig', [
            'livrables' => $livrablesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_livrables_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $livrable = new Livrables();
        $form = $this->createForm(LivrablesType::class, $livrable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($livrable);
            $entityManager->flush();

            return $this->redirectToRoute('app_livrables_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('livrables/new.html.twig', [
            'livrable' => $livrable,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_livrables_show', methods: ['GET'])]
    public function show(Livrables $livrable): Response
    {
        return $this->render('livrables/show.html.twig', [
            'livrable' => $livrable,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_livrables_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Livrables $livrable, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LivrablesType::class, $livrable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_livrables_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('livrables/edit.html.twig', [
            'livrable' => $livrable,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_livrables_delete', methods: ['POST'])]
    public function delete(Request $request, Livrables $livrable, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$livrable->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($livrable);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_livrables_index', [], Response::HTTP_SEE_OTHER);
    }
}
