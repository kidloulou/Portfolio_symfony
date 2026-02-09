<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        return $this->render('main/home.html.twig');
    }

    #[Route('/projets', name: 'app_projects')]
    public function projects(): Response
    {
        $projets = [
            [
                'titre' => 'Site E-commerce',
                'description' => 'Une boutique en ligne complète sur les bateau télécomander.',
                'technos' => ['Symfony', 'MySQL', 'Twig']
            ],
            [
                'titre' => 'Application de Pointage',
                'description' => " Appli qui gere la continuitété de l'entreprise .",
                'technos' => ['PHP 8', 'API Rest']
            ],
            [
                'titre' => 'Mon Portfolio',
                'description' => 'Le site sur lequel vous naviguez.',
                'technos' => ['Symfony', 'MVC']
            ],
        ];

        return $this->render('main/projets.html.twig', [
            'projets' => $projets
        ]);
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('main/cv.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('main/contact.html.twig');
    }
}