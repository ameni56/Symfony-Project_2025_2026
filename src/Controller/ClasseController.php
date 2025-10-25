<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/classe')]
final class ClasseController extends AbstractController
{
    #[Route('/', name: 'app_classe')]
    public function index(): Response
    {
        return $this->render('classe/index.html.twig', [
            'controller_name' => 'ClasseController',
        ]);
    }

#[Route("/name/{name}",name:"show_service")]
    function showService($name):Response
    {
return $this->render("classe/showservice.html.twig",[
    'name'=>$name
]);
    }

    #[Route("/index",name:"index")]
    public function goToIndex(){
        return $this->redirectToRoute('app_classe');

    }
}
