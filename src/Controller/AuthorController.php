<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Author;
use App\Form\AuthorType;


// #[Route('/author')]
final class AuthorController extends AbstractController
{

    //  private AuthorRepository $authorRepository;

    //  function __construct(AuthorRepository $authorRepository){
    //  $this->authorRepository=$authorRepository;
    //  }



#[Route('/add', name: 'add')]
    public function add(Request $request, ManagerRegistry $doctrine): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($author);
            $entityManager->flush();
            return $this->redirectToRoute('findAllAuthors');
        }

        return $this->render('author/add.html.twig', [
          
            'form' => $form->createView(),
        ]);
    }
    #[Route('/update/{id}', name: 'updateAuthor')]
public function update(Request $request, ManagerRegistry $doctrine,AuthorRepository $authorRepository, int $id): Response
{
    $entityManager = $doctrine->getManager();
    $author =$authorRepository->find($id);
    

    $form = $this->createForm(AuthorType::class, $author);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->flush();
        return $this->redirectToRoute('findAllAuthors');
    }

    return $this->render('author/update.html.twig', [
        'form' => $form->createView(),
    ]);
}

    #[Route('/deleteAuthor/{id}', name: "deleteAuthor")]
public function deleteAuthor(ManagerRegistry $doctrine, int $id): Response
{
    $entityManager = $doctrine->getManager();

    
    $author = $entityManager->getRepository(Author::class)->find($id);

   
    $entityManager->remove($author);
    $entityManager->flush();

    return new Response("Auteur supprimé avec succès : " . $author->getUsername());
}




    #[Route('/find/{id}', name:'finddd')]
    public function findAuthorId($id,AuthorRepository $authorRepository):Response{

    $author=$authorRepository->find($id);
    return $this->render('author/author.html.twig',[
        'author'=> $author
    ]);


}


    #[Route('/authorAll',name:'findAllAuthors')]
    public function findAllAuthors(AuthorRepository $authorRepository):Response{
    $authors=$authorRepository->findAll();
    return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);

    }
   
    #[Route('/getAllAuthorNbBooksCroissant',name:'getAllAuthorNbBooksCroissant')]
    public function getAllAuthorNbBooksCroissant(ManagerRegistry $doctrine):Response{
     
        $em=$doctrine->getManager();
        $query=$em->createQuery('SELECT a FROM App\Entity\Author a ORDER BY a.nbr_books DESC');
        $authors=$query->getResult();
        return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);
}
   #[Route('/getAuthorsByNumber/{number}',name:'getAuthorsByNumber')]
    public function getAuthorsByNumber(ManagerRegistry $doctrine,int $number):Response{
        $em=$doctrine->getManager();
        $query=$em->createQuery('SELECT a FROM App\Entity\Author a WHERE a.nbr_books>:nbr ');
        $query->setParameter('nbr',$number);
        $authors=$query->getResult();
        return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);



    }
#[Route('/getUsername',name:'getUsername')]
    public function getUsername(AuthorRepository $authorRepository):Response{
        $authors=$authorRepository->getAuthorsByUsername();
           return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);
    }

    #[Route('/DeleteAuthor/{id}',name:'DeleteAuthor')]
    public function DeleteAuthorById(AuthorRepository $authorRepository,$id):Response{
   $author=$authorRepository->deleteAuthorById($id);
    
   return $this->redirectToRoute('findAllAuthors');

    }

#[Route('/getAuthorByUsernameAndEmail/{username}/{email}',name:'getAuthorByUsernameAndEmail')]
    public function getAuthorByUsernameAndEmail(AuthorRepository $authorRepository,$username,$email):Response{
    $authors=$authorRepository->getAuthorByUsernameAndEmail($username,$email);
   return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);   
}

 #[Route('/getAuthorByUsername',name:'getAuthorByUsername')]
public function getAuthorByUsername(AuthorRepository $authorRepository){
    $authors=$authorRepository->getAuthorByUsername();
     return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]); 


}
 #[Route('/getLivreByAuthorUsername/{username}',name:'getLivreByAuthorUsername')]
public function getLivreByAuthorUsername(AuthorRepository $authorRepository, $username){

    $author=$authorRepository->findLivreByAuthorUsername($username);
     return $this->render('author/author_livre.html.twig',[
        'author'=> $author
    ]); 
}





#[Route('/findByUsername/{username}', name:'findByUsername')]
    public function findByUsername($username):Response{

    $authors=$this->authorRepository->findBy(['username'=>$username]);
    return $this->render('author/listAuthors.html.twig',[
        'authors'=> $authors
    ]);


}

#[Route('/findByOneUsername/{username}', name:'findByOneUsername')]
    public function findOneByUsername($username):Response{

    $author=$this->authorRepository->findOneBy(['username'=>$username]);
    return $this->render('author/authorId.html.twig',[
        'author'=> $author
    ]);


}

//     #[Route('/createAuthor', name: "createAuthor")]
// public function createAuthor(ManagerRegistry $doctrine): Response
// {
//     // Récupération de l'EntityManager
//     $entityManager = $doctrine->getManager();

//     // Création d'un nouvel auteur
//     $author = new Author();
//     $author->setUsername('newAuthor'); // correction de la casse
//     $author->setEmail('test@example.com'); // mettre un email valide
//     $author->setPicture('newauthor.jpg'); // correspond à la propriété picture
//     $author->setNbrBooks(200);

//     // Persister et sauvegarder en base
//     $entityManager->persist($author);
//     $entityManager->flush();

//     // Retourner une réponse simple
//     return new Response("Author created successfully with username: " . $author->getUsername());
// }

}
