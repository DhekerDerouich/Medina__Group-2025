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
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/livrables')]
final class LivrablesController extends AbstractController
{
    #[Route('/', name: 'app_livrables_index')]
    public function index(Request $request, LivrablesRepository $livrablesRepository, PaginatorInterface $paginator): Response
    {
        $stageId = $request->query->get('stage_id');

        $queryBuilder = $livrablesRepository->createQueryBuilder('l');
        if ($stageId) {
            $queryBuilder->where('l.stage = :stageId')
                         ->setParameter('stageId', $stageId);
        }
        $query = $queryBuilder->getQuery();

        $livrables = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            5// Items per page
        );

        return $this->render('livrables/index.html.twig', [
            'livrables' => $livrables,
            'stageId' => $stageId
        ]);
    }

    #[Route('/new', name: 'app_livrables_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, LivrablesRepository $livrablesRepository): Response
    {
        $stagiaireId = $request->query->get('stagiaire_id');
        $stagiaire = $em->getRepository(Stagiaires::class)->find($stagiaireId);

        if (!$stagiaire) {
            throw $this->createNotFoundException('Stagiaire introuvable');
        }

        $livrable = new Livrables();
        $livrable->setStagiaire($stagiaire);
        $livrable->setDateAjout(new \DateTimeImmutable());

        $stage = $stagiaire->getStage();
        if ($stage) {
            $livrable->setStage($stage);
        }

        $form = $this->createForm(LivrablesType::class, $livrable);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFiles = $form->get('fichiers')->getData();

            foreach ($uploadedFiles as $uploadedFile) {
                $livrableFichier = new LivrableFichier();
                $livrableFichier->setFichierFile($uploadedFile);

                $fileType = $this->determineFileType($uploadedFile);
                $livrableFichier->setTypeFichier($fileType);

                if ($livrable->getTypeFichier() === null) {
                    $livrable->setTypeFichier($fileType);
                }

                $livrable->addFichier($livrableFichier);
                $em->persist($livrableFichier);
            }

            $em->persist($livrable);
            $em->flush();

            $this->addFlash('success', 'Livrable ajouté avec succès.');

            $stagiaireLivrables = $livrablesRepository->findBy(['stagiaire' => $stagiaire], ['date_ajout' => 'DESC']);

            return $this->render('livrables/new.html.twig', [
                'form' => $form->createView(),
                'stagiaire' => $stagiaire,
                'stagiaire_livrables' => $stagiaireLivrables,
            ]);
        }

        $stagiaireLivrables = $livrablesRepository->findBy(['stagiaire' => $stagiaire], ['date_ajout' => 'DESC']);

        return $this->render('livrables/new.html.twig', [
            'form' => $form->createView(),
            'stagiaire' => $stagiaire,
            'stagiaire_livrables' => $stagiaireLivrables,
        ]);
    }

    private function determineFileType(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType();

        $typeMapping = [
            'application/pdf' => 'pdf',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'ppt',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'doc',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xls',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'application/zip' => 'zip',
            'application/x-zip-compressed' => 'zip',
        ];

        return $typeMapping[$mimeType] ?? 'other';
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

                $fileType = $this->determineFileType($uploadedFile);
                $livrableFichier->setTypeFichier($fileType);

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

        $referer = $request->request->get('referer');

        if ($referer === 'app_livrables_new') {
            $stagiaireId = $request->query->get('stagiaire_id') ?? $livrable->getStagiaire()?->getId();
            return $this->redirectToRoute('app_livrables_new', ['stagiaire_id' => $stagiaireId], Response::HTTP_SEE_OTHER);
        } elseif ($referer === 'app_livrables_index') {
            $stageId = $request->query->get('stage_id');
            return $this->redirectToRoute('app_livrables_index', ['stage_id' => $stageId], Response::HTTP_SEE_OTHER);
        }

        return $this->redirectToRoute('app_livrables_index', [], Response::HTTP_SEE_OTHER);
    }
}