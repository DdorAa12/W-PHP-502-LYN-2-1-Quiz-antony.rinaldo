<?php

namespace App\Controller;

use App\Form\UserType;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class ProfileController extends AbstractController
{

    public function __construct(private EmailVerifier $emailVerifier)
    {
    }

//    #[Route('/profile', name: 'app_profile')]
    public function index(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {


        $user = $this->getUser();

        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
          if($form->get('plainPassword')) {
              dd($form->get('plainPassword'));

              $user->setPassword(
                  $userPasswordHasher->hashPassword(
                      $user,
                      $form->get('plainPassword')->getData()
                  )
              );

              $entityManager->flush();
          };

            if($form->isValid()) {

            }
            $entityManager->refresh($user);
        }

        $this->emailVerifier->sendEmailConfirmation('app_verify_email', $user,
            (new TemplatedEmail())
                ->from(new Address('antony69.rinaldo@outlook.com', 'My Quizz'))
                ->to($user->getEmail())
                ->subject('Please Confirm your Email')
                ->htmlTemplate('registration/confirmation_email.html.twig')
        );

        return $this->render('profile/index.html.twig', [
            "email" => $user->getEmail(),
            "form" => $form
        ]);

    }

}
