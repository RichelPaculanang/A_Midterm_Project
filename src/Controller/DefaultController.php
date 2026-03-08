<?php
// src/Controller/DefaultController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Redirect root (/) to the login page
        return $this->redirectToRoute('app_login');
    }

    #[Route('/test', name: 'test')]
    public function test(): Response
    {
        return new Response('Test OK - App is working!');
    }
}
