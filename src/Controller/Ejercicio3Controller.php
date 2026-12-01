<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Ejercicio3Controller extends AbstractController
{

    #[Route('/panel', name: 'app_ejercicio3_1')]
    public function index(): Response
    {
    return $this->redirectToRoute('app_ejercicio2_1', [
        'id' => 1,
    ]);
    }


    #[Route('/normativa', name: 'app_ejercicio3_2')]
    public function url(): Response
    {
      return $this->redirect('https://symfony.com/doc');
    }

}
