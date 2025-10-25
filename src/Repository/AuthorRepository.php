<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Author>
 */
class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }

  

   public function getAuthorsByUsername(){
    $em=$this->getEntityManager();
    $query=$em->createQuery('SELECT a FROM App\Entity\Author a WHERE a.username LIKE :nom');
    $query->setParameter('nom','AUTHOR1');
    return $query->getResult();

   }
  public function deleteAuthorById($id){
    $em=$this->getEntityManager();
    $query=$em->createQuery('DELETE FROM App\Entity\Author a WHERE a.id=:id');
    $query->setParameter('id',$id);
    return $query->getResult();

  }

  public function getAuthorByUsernameANDEmail($username,$email){
    return $this->createQueryBuilder('a')
    ->Where('a.username LIKE :username')
    ->AndWhere('a.email LIKE :email')
    ->setParameter('username',$username)
    ->setParameter('email',$email)
    ->getQuery()
    ->getResult();

  }
  public function getAuthorByusername(){
    return $this->createQueryBuilder('a')
    ->orderBy('a.username','DESC')
    ->getQuery()
    ->getResult();
  }

public function findLivreByAuthorUsername($username){
  return $this->createQueryBuilder('a')
  ->join('a.livres','l')
  ->addSelect('l')
  ->where('a.username=:username')
  ->setParameter('username',$username)
  ->getQuery()
  ->getOneOrNullResult();
}

  

    //    /**
    //     * @return Author[] Returns an array of Author objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Author
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
