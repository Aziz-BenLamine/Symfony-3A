<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'identifiant' => 'home',
        ]);
    }

    #[Route('/hello/{id}', name: 'app_hello')]
    public function hello($id): Response
    {
        return new Response('Hello SI ' . $id);
    }

    #[Route('/author/{name}', name: 'showAuthor')]
    public function showAuthor(String $name)
    {
        return $this->render('author/show.html.twig', [
            'name' => $name,
        ]);
    }

    public function listAuthors()
    {
        $authors = array(
            array('id' => 1,'picture'=> 'assets/images/calculus.png','username' => 'John Doe', 'email' =>'buckstabu1@gmail.com', 'nb_books'=>100),
            array('id' => 2,'picture'=> 'assets/images/Rammstein.png','username' => 'Jane Smith', 'email' =>'buckstabu2@gmail.com', 'nb_books'=>50),
            array('id' => 3,'picture'=> 'assets/images/RedHat.png','username' => 'Alice Johnson', 'email' =>'buckstabu3@gmail.com', 'nb_books'=>30),
        );
        return $authors;
    }

    #[Route('/authors', name: 'list_authors')]
    public function listAuthorsPage(): Response
    {
        $auteurs = $this->listAuthors();
        return $this->render('author/list.html.twig', [
            'auteurs' => $auteurs,
        ]);
    }

    #[Route('/authordetails/{id}', name: 'authorDetails')]
    public function authorDetails($id)
    {
        $authors = $this->listAuthors();
        foreach ($authors as $author) {
            if ($author['id'] == $id) {
                return $this->render('author/showAuthor.html.twig', [
                    'author' => $author,
                ]);
            }
        }
    }

}
