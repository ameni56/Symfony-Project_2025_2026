<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AdresseRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Adresse;
use App\Form\AdresseType;
final class AdresseController extends AbstractController
{
    #[Route('/adresse', name: 'app_adresse')]
    public function index(): Response
    {
        return $this->render('adresse/index.html.twig', [
            'controller_name' => 'AdresseController',
        ]);
    }
    
#[Route('/addAdresse', name: 'addAdresse')]
    public function add(Request $request, ManagerRegistry $doctrine): Response
    {
        $adresse = new Adresse();
        $form = $this->createForm(AdresseType::class, $adresse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($adresse);
            $entityManager->flush();
        }

        return $this->render('adresse/add.html.twig', [
          
            'form' => $form->createView(),
        ]);
    }

    
    #[Route('/adresseAll',name:'findAllAdresses')]
    public function findAllAdresses(AdresseRepository $adresseRepo):Response{
    $adresses=$adresseRepo->findAll();
    return $this->render('adresse/listAdresses.html.twig',[
        'adresses'=> $adresses
    ]);

    }
    
 

#[Route('/deleteAdresse/{id}', name: "deleteAdresse")]
public function deleteAdresse(ManagerRegistry $doctrine, int $id): Response
{
    $entityManager = $doctrine->getManager();

 $adresse = $entityManager->getRepository(Adresse::class)->find($id);
  $entityManager->remove($adresse);
    $entityManager->flush();

    return new Response("Adresse supprimée avec succès : ");
}

}
