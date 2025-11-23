<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Category;

use App\Form\BookType;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;



final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(): Response
    {
        return $this->render('category/index.html.twig', [
            'controller_name' => 'CategoryController',
        ]);
    }


    #[Route('/addCategory', name: 'add_category')]
    public function addCategory (ManagerRegistry $doctrine,Request $request)

    {
        $book = new Category();
        $form = $this->createForm(BookType::class, $category);
        $form->handleRequest($request);
        if($form->isSubmitted() ) {
            $em=$doctrine->getManager();
            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('add_category');
        }

        return $this->render('category/add.html.twig', ["formulaireBook"=>$form]);

    }




}
