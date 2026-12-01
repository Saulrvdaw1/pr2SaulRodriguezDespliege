<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Ejercicio1Controller extends AbstractController
{
    #[Route('/doble/{numero}', name: 'app_ejercicio1_1')]
    public function doblar(int $numero): Response
    {
        $resultado =  $numero*$numero;
        return $this->render('ejercicio1/index.html.twig', [
            'controller_name' => 'Ejercicio1Controller',
            'resultado' => $resultado,
        ]);
    }

    #[Route('/resta/{a}/{b}', name: 'app_ejercicio1_2')]
    public function resta(int $a, int $b): Response
    {
        $resultado =  $a-$b;
        return $this->render('ejercicio1/resta.html.twig', [
            'controller_name' => 'Ejercicio1Controller',
            'resultado' => $resultado,
        ]);
    }

    #[Route('/porcentaje/{numero}/{porcentaje?10}', name: 'app_ejercicio1_3')]
    public function porcentaje(int $numero, int $porcentaje): Response
    {
        $resultado =  $numero*($porcentaje/100);
        return $this->render('ejercicio1/porcentaje.html.twig', [
            'controller_name' => 'Ejercicio1Controller',
            'resultado' => $resultado,
        ]);
    }

}
