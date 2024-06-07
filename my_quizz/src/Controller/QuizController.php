<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Question;
use App\Entity\Reponse;
use App\Form\CategorieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class QuizController extends AbstractController
{
    #[Route('/quiz/create', name: 'quiz.create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $categorie = new Categorie();

        for ($i = 0; $i < 10; $i++) {
            $question = new Question();
            $question->setIdCategorie($categorie);
            for ($j = 0; $j < 3; $j++) {
                $reponse = new Reponse();
                $reponse->setIdQuestion($question);
                $question->addReponse($reponse);
            }
            $categorie->addQuestion($question);
            $em->persist($question);
        }

        $form = $this->createForm(CategorieType::class, $categorie);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

//            return $this->redirectToRoute('quiz.success');
        }

        return $this->render('quiz/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
