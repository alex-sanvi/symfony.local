<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Contacto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PagesController extends AbstractController
{
    #[Route(
        name: 'app_homepage',
        path: '/'
    )]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->render('pages/home.html.twig');
    }

    #[Route(
        name: 'app_about',
        path: '/about'
    )]
    public function about(): Response
    {
        return $this->render('pages/about.html.twig');
    }
}

