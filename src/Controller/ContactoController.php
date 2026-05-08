<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Contacto;
use App\Form\ContactoType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/contactos')]
class ContactoController extends AbstractController
{
    #[Route(
        name: 'app_contacto_index',
        path: '/'
    )]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $contactosRepository = $entityManager->getRepository(Contacto::class);

        $search = $request->request->get('search');

        $contactos = $contactosRepository->findByNombreOTelefono($search);

        return $this->render(
            'contactos/index.html.twig',
            [
                'contactos' => $contactos
            ]
        );
    }

    #[Route('/new', name: 'app_contacto_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $contacto = new Contacto();
        $form = $this->createForm(ContactoType::class, $contacto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($contacto);
            $entityManager->flush();

            return $this->redirectToRoute('app_contacto_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('contactos/new.html.twig', [
            'contacto' => $contacto,
            'form' => $form,
        ]);
    }
}
