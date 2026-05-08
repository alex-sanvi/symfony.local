<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\BLL\ContactoBLL;
use App\Controller\Api\BaseApiController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class ContactoApiController extends BaseApiController
{
    #[Route(
        '/contactos.{_format}',
        name: "post_contactos",
        requirements: [
            '_format' => 'json'
        ],
        defaults: [
            '_format' => 'json'
        ],
        methods: ['POST']
    )]
    public function post(Request $request, ContactoBLL $contactoBLL)
    {
        $data = $this->getContent($request);
        $dataContacto = $contactoBLL->nuevoContacto(
            $data['nombre'],
            $data['telefono'],
            $data['edad'],
            $data['idCiudad']
        );
        return $this->getResponse($dataContacto, Response::HTTP_CREATED);
    }
}
