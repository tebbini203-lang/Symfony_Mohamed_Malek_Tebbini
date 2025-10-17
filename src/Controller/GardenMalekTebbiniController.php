<?php

namespace App\Controller;

use App\Entity\GardenMalekTebbini;
use App\Form\GardenMalekTebbiniType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GardenMalekTebbiniController extends AbstractController
{
    #[Route('/garden/malek/tebbini', name: 'app_garden_malek_tebbini')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $GardenMalekTebbinis = $entityManager->getRepository(GardenMalekTebbini::class)->findAll();

        return $this->render('garden_malek_tebbini/index.html.twig', [
            'GardenMalekTebbinis' => $GardenMalekTebbinis,
        ]);
    }

    #[Route('/garden/malek/tebbini/new', name: 'GardenMalekTebbini_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $joueur = new GardenMalekTebbini();
        $form = $this->createForm(GardenMalekTebbiniType::class, $joueur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($joueur);
            $entityManager->flush();

            $this->addFlash('success', 'Jardin ajouté avec succès !');
            return $this->redirectToRoute('app_garden_malek_tebbini');
        }

        return $this->render('garden_malek_tebbini/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/garden/malek/tebbini/delete/{id}', name: 'garden_delete')]
    public function delete(int $id, EntityManagerInterface $entityManager): Response
    {
        $garden = $entityManager->getRepository(GardenMalekTebbini::class)->find($id);

        if ($garden) {
            $entityManager->remove($garden);
            $entityManager->flush();
            $this->addFlash('success', 'Jardin supprimé avec succès !');
        } else {
            $this->addFlash('error', 'Jardin introuvable.');
        }

        return $this->redirectToRoute('app_garden_malek_tebbini');
    }

    #[Route('/garden/malek/tebbini/edit/{id}', name: 'garden_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        $garden = $entityManager->getRepository(GardenMalekTebbini::class)->find($id);

        if (!$garden) {
            throw $this->createNotFoundException('Jardin introuvable.');
        }

        $form = $this->createForm(GardenMalekTebbiniType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Jardin mis à jour avec succès !');

            return $this->redirectToRoute('app_garden_malek_tebbini');
        }

        return $this->render('garden_malek_tebbini/edit.html.twig', [
            'form' => $form->createView(),
            'garden' => $garden,
        ]);
    }
    #[Route('/garden/malek/tebbini/show/{id}', name: 'garden_show')]
public function show(int $id, EntityManagerInterface $entityManager): Response
{
    $garden = $entityManager->getRepository(GardenMalekTebbini::class)->find($id);

    if (!$garden) {
        throw $this->createNotFoundException('Jardin non trouvé.');
    }

    return $this->render('garden_malek_tebbini/show.html.twig', [
        'garden' => $garden,
    ]);
}
}
