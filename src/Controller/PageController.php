<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
# OLD use Symfony\Component\Routing\Annotation\Route;

class PageController
{
    #[Route('/'), Route('/home')]
    public function index(): Response
    {
        return new Response('Hello World!');
    }

}
