<?php

namespace App\Controller;

use App\Entity\Participant;
use App\Form\ParticipantType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;


final class ParticipantController extends AbstractController
{
    #[Route('/participant', name: 'app_participant')]
    public function index(): Response
    {
        return $this->render('participant/index.html.twig');
    }

     #[Route('/createParticipant', name: 'participant_create')]
    public function create(EntityManagerInterface $entityManager, Request $request, UserPasswordHasherInterface $passwordHasher): Response
    {
       $participant = new Participant();
      
     $form = $this->createForm(ParticipantType::class, $participant);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $participant->getPlainPassword();
            if ($plainPassword) {
                $hashedPassword = $passwordHasher->hashPassword($participant, $plainPassword);
                $participant->setPassword($hashedPassword);
                $participant->eraseCredentials();
            }

            $entityManager->persist($participant);
            $entityManager->flush();
            if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('list_participants');
        }

            return $this->redirectToRoute('app_login');
        }
        return $this->render(
            'participant/create.html.twig',
            ['f' => $form->createView()]
        );

}

 #[Route('/admin/editP/{id}', name: 'participant_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, EntityManagerInterface $em): Response
    {
        $participant = $em->getRepository(Participant::class)->find($id);
        if (!$participant) {
            throw $this->createNotFoundException(
                'No Participant found for id ' . $id
            );
        }

        $form = $this->createForm(ParticipantType::class, $participant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('list_participants');
        }

        return $this->render(
            'participant/create.html.twig',
            [
                'f' => $form->createView(),
                'participant' => $participant,
            ]
        );
    }

    #[Route('/admin/participant/{id}', name: 'participant_show')]
   public function getParticipant(EntityManagerInterface $entityManager, int $id)
    {
        $participant = $entityManager->getRepository(Participant::class)->find($id);

        if (!$participant) {
            throw $this->createNotFoundException(
                'No participant found for id ' . $id
            );
        }

        return $this->render('participant/participant.html.twig', [
            'participant' => $participant
        ]);
    }


#[Route('/admin/listParticipant', name: 'list_participants')]
    public function ListFormations(EntityManagerInterface $entityManager, Request $request): Response
    {
        $participants = $entityManager->getRepository(Participant::class)->findAll();
        $form = $this->createFormBuilder()
        ->add("nom",TextType::class) 
        ->add('Valider', SubmitType::class)
        ->getForm();
        $form->handleRequest($request);
        
        $repo = $entityManager->getRepository(Participant::class);
        $participants = $repo->findAll();
        // lancer la recherche quand on clique sur le bouton
        if ($form->isSubmitted())
        {
        $data = $form->getData();
       $participants = $repo->recherche($data['nom']);
        }
        return $this->render('participant/list.html.twig', [
            'participants' => $participants,
            'f' => $form->createView()
        ]);
    }


     #[Route('/admin/participant_delete/{id}', name: 'participant_delete')]
    public function delete(EntityManagerInterface $entityManager, int $id): Response
    {
        $participant = $entityManager->getRepository(Participant::class)->find($id);

        if (!$participant) {
            throw $this->createNotFoundException(
                'No participant found for id ' . $id
            );
        }
        $entityManager->remove($participant);
        $entityManager->flush();

        return $this->redirectToRoute('list_participants');
    }


    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Récupère les erreurs de login
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();
        return $this->render('participant/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);


    }

    #[Route('/mes-formations', name: 'participant_formations')]
    public function myFormations(): Response
    {
        $participant = $this->getUser();

        if (!$participant instanceof Participant) {
            throw $this->createAccessDeniedException();
        }

        $formations = $participant->getFormation()
            ? [$participant->getFormation()]
            : [];

        return $this->render('participant/formations.html.twig', [
            'formations' => $formations,
        ]);
    }
          
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
    }



    
}