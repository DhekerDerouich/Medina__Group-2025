<?php

namespace App\Controller;

use App\Entity\Livrables;
use App\Entity\LivrableFichier;
use App\Entity\Stagiaires;
use App\Form\LivrablesType;
use App\Repository\LivrablesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;


#[Route('/livrables')]
final class LivrablesController extends AbstractController
{
    /*#[Route(name: 'app_livrables_index', methods: ['GET'])]
    public function index(LivrablesRepository $livrablesRepository): Response
    {
        return $this->render('livrables/index.html.twig', [
            'livrables' => $livrablesRepository->findAll(),
        ]);
    }*/
    #[Route('/', name: 'app_livrables_index')]
    public function index(Request $request, LivrablesRepository $livrablesRepository): Response
    {
        $stageId = $request->query->get('stage_id');

        if ($stageId) {
            $livrables = $livrablesRepository->findBy(['stage' => $stageId]);
        } else {
            $livrables = $livrablesRepository->findAll();
        }

        return $this->render('livrables/index.html.twig', [
            'livrables' => $livrables,
            'stageId' => $stageId
        ]);
    }

    #[Route('/new', name: 'app_livrables_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $stagiaireId = $request->query->get('stagiaire_id');
        $stagiaire = $em->getRepository(Stagiaires::class)->find($stagiaireId);

        if (!$stagiaire) {
            throw $this->createNotFoundException('Stagiaire introuvable');
        }

        $livrable = new Livrables();
        $livrable->setStagiaire($stagiaire);
        $livrable->setDateAjout(new \DateTimeImmutable());

        $form = $this->createForm(LivrablesType::class, $livrable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFiles = $form->get('fichiers')->getData();

            if (empty($uploadedFiles)) {
                $this->addFlash('error', 'Veuillez sélectionner au moins un fichier.');
                return $this->render('livrables/new.html.twig', [
                    'form' => $form->createView(),
                    'stagiaire' => $stagiaire,
                ]);
            }

            foreach ($uploadedFiles as $uploadedFile) {
                $livrableFichier = new LivrableFichier();
                $livrableFichier->setFichierFile($uploadedFile);
                $livrable->addFichier($livrableFichier);
                $em->persist($livrableFichier); // Persist each LivrableFichier explicitly
            }

            $em->persist($livrable);
            $em->flush();

            $this->addFlash('success', 'Livrable ajouté avec succès.');
            return $this->redirectToRoute('app_stagiaires_index');
        }

        return $this->render('livrables/new.html.twig', [
            'form' => $form->createView(),
            'stagiaire' => $stagiaire,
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
    public function edit(Request $request, Livrables $livrable, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(LivrablesType::class, $livrable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFiles = $form->get('fichiers')->getData();

            foreach ($uploadedFiles as $uploadedFile) {
                $livrableFichier = new LivrableFichier();
                $livrableFichier->setFichierFile($uploadedFile);
                $livrable->addFichier($livrableFichier);
            }

            $em->flush();

            $this->addFlash('success', 'Livrable modifié avec succès.');
            return $this->redirectToRoute('app_stagiaires_index');
        }

        return $this->render('livrables/edit.html.twig', [
            'form' => $form->createView(),
            'livrable' => $livrable,
        ]);
    }

    #[Route('/{id}', name: 'app_livrables_delete', methods: ['POST'])]
    public function delete(Request $request, Livrables $livrable, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $livrable->getId(), $request->request->get('_token'))) {
            $em->remove($livrable);
            $em->flush();
            $this->addFlash('success', 'Livrable supprimé avec succès.');
        }

        return $this->redirectToRoute('app_livrables_index', [], Response::HTTP_SEE_OTHER);
    }
}