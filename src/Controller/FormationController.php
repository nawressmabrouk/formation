<?php

namespace App\Controller;

use App\Entity\Formation;
use App\Form\FormationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FormationController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(EntityManagerInterface $entityManager): Response
    {
        $formationRepository = $entityManager->getRepository(Formation::class);

        return $this->render('home/index.html.twig', [
            'formations' => $formationRepository->findBy([], ['beginAt' => 'ASC'], 3),
            'formation_count' => $formationRepository->count([]),
        ]);
    }

    #[Route('/formation', name: 'app_formation')]
    public function index(): Response
    {
        return $this->render('formation/index.html.twig', [
            'controller_name' => 'FormationController',
        ]);
    }


    #[Route('/admin/createFormation', name: 'formation_create')]
    public function create(EntityManagerInterface $entityManager, Request $request): Response
    {
         $formation = new Formation(); 

       $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            $entityManager->persist($formation);
            $entityManager->flush();
            return $this->redirectToRoute('list_formations');
        }
        return $this->render(
            'formation/create.html.twig',
            ['f' => $form->createView()]
        );

    }

    #[Route('/admin/editF/{id}', name: 'formation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, EntityManagerInterface $em): Response
    {
        $formation = $em->getRepository(Formation::class)->find($id);
        if (!$formation) {
            throw $this->createNotFoundException(
                'No Formation found for id ' . $id
            );
        }

        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('list_formations');
        }

        return $this->render(
            'formation/create.html.twig',
            [
                'f' => $form->createView(),
                'formation' => $formation,
            ]
        );
    }


      #[Route('/formation/{id}', name: 'formation_show')]
   public function getFormation(EntityManagerInterface $entityManager, int $id)
    {
        $formation = $entityManager->getRepository(Formation::class)->find($id);

        if (!$formation ) {
            throw $this->createNotFoundException(
                'No formation found for id ' . $id
            );
        }

        return $this->render('formation/formation.html.twig', [
            'formation' => $formation   
        ]);
    }

    
    #[Route('/listFormations', name: 'list_formations')]
    public function ListFormations(EntityManagerInterface $entityManager, Request $request): Response
    {
        $formations = $entityManager->getRepository(Formation::class)->findBy([],['beginAt' => 'ASC']);
        $form = $this->createFormBuilder()
        ->add("titre",TextType::class) 
        ->add('Valider', SubmitType::class)
        ->getForm();
        $form->handleRequest($request);
        
        $repo = $entityManager->getRepository(Formation::class);
        $lesCandidats = $repo->findAll();
        // lancer la recherche quand on clique sur le bouton
        if ($form->isSubmitted())
        {
        $data = $form->getData();
       $formations = $repo->recherche($data['titre']);
        }
        return $this->render('formation/list.html.twig', [
            'formations' => $formations,
            'f' => $form->createView()
        ]);
    }


    #[Route('/admin/formation_delete/{id}', name: 'formation_delete')]
    public function delete(EntityManagerInterface $entityManager, int $id): Response
    {
        $formation = $entityManager->getRepository(Formation::class)->find($id);

        if (!$formation) {
            throw $this->createNotFoundException(
                'No formation found for id ' . $id
            );
        }

        $entityManager->remove($formation);
        $entityManager->flush();

        return $this->redirectToRoute('list_formations');
    }



}
