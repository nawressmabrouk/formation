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
            return $this->redirectToRoute('list_participants');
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
    public function ListParticipants(EntityManagerInterface $entityManager): Response
    {
        $participants = $entityManager->createQueryBuilder()
            ->select('participant.id AS id, participant.nom AS nom, participant.email AS email, participant.isSubscribe AS isSubscribe, participant.fonction AS fonction, participant.telephone AS telephone, formation.id AS formationId, formation.titre AS formationTitle, IDENTITY(participant.formation) AS linkedFormationId')
            ->from(Participant::class, 'participant')
            ->leftJoin('participant.formation', 'formation')
            ->getQuery()
            ->getResult();

        return $this->render('participant/list.html.twig', [
            'participants' => $participants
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
          
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
    }



    
}