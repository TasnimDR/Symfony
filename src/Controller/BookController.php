<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\AuthorType;
use App\Form\BookType;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }

    #[Route('/addBook', name: 'add_book')]
    public function addBook (ManagerRegistry $doctrine,Request $request)

    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);
        if($form->isSubmitted() ) {
            $em=$doctrine->getManager();
            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('list_book');
        }

        return $this->render('book/add.html.twig', ["formulaireBook"=>$form]);

    }

    #[Route('/listBook', name: 'list_book')]
    public function listBook(BookRepository $repository){
        $books = $repository->findAll();
        return $this->render('book/list.html.twig', ["tabBooks"=>$books]);
    }
    #[Route('/updateBook/{id}', name: 'updateBook')]
    public function updateBooks(ManagerRegistry $doctrine, Request $request, BookRepository $repository, $id)
    {
        $book = $repository->find($id);
        $formBook = $this->createForm(BookType::class, $book); // ✅ corrected form type
        $formBook->handleRequest($request);

        if ($formBook->isSubmitted()) {
            $em = $doctrine->getManager();
            $em->flush();
            return $this->redirectToRoute('list_book');
        }

        return $this->render('book/update.html.twig', [
            'formulaireBook' => $formBook,
        ]);
    }
    #[Route('/removeBook/{id}', name: 'remove_book')]
    public function deleteBook(BookRepository $repository, $id, ManagerRegistry $doctrine)
    {
        $book = $repository->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        $em = $doctrine->getManager();
        $em->remove($book);
        $em->flush();

        return $this->redirectToRoute('list_book');
    }
    #[Route('/showBook/{id}', name: 'show_book')]
    public function show(BookRepository $repository, $id): Response
    {
        $book = $repository->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        return $this->render('book/show.html.twig', [
            'book' => $book,
            'authors' => $book->getAuthor(), // assuming a Book has a relation to authors
        ]);
    }




}
