<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\MessageGenerator;

final class RandomMessageController extends AbstractController
{

    #[Route('/random/message', name: 'app_random_message')]
    public function index(): Response
    {
        return $this->render('random_message/index.html.twig', [
            'controller_name' => 'RandomMessageController',
        ]);
    }


      #[Route('/random', name: 'random')]

   public function home(MessageGenerator $messageGenerator): Response

   {

       $message = $messageGenerator->getHappyMessage();

 

       return new Response("<h1>Citation du jour :</h1><p>$message</p>");

   }
}
