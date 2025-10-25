<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\LivreRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Form\LivreType;
use App\Service\MessageGenerator;


use App\Entity\Livre;
final class LivreController extends AbstractController
{
    #[Route('/livre', name: 'app_livre')]
    public function index(): Response
    {
        return $this->render('livre/index.html.twig', [
            'controller_name' => 'LivreController',
        ]);
    }
    #[Route('/addLivre', name: 'addLivre')]
    public function add(Request $request, ManagerRegistry $doctrine): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($livre);
            $entityManager->flush();
        }

        return $this->render('livre/add.html.twig', [
           
            'form' => $form->createView(),
        ]);
    }
#[Route('/books/search', name: 'book_search')]
public function search(Request $request, LivreRepository $bookRepository): Response
{
    $nom = $request->query->get('nom'); 
    $book = null;

    if ($nom) {
        $book = $bookRepository->searchBookByRef($nom);
    }

    return $this->render('livre/search.html.twig', [
        'book' => $book,
        'nom' => $nom,
    ]);
}

#[Route('/MessageGenerator', name: 'MessageGenerator')]

   public function home(MessageGenerator $messageGenerator): Response

   {

       $message = $messageGenerator->getHappyMessage();

 

       return new Response("<h1>Citation du jour :</h1><p>$message</p>");

   } 
    
    
}
