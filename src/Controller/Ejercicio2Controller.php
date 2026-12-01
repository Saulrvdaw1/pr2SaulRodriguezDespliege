<?php

namespace App\Controller;

use phpDocumentor\Reflection\Types\Integer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Ejercicio2Controller extends AbstractController
{
    #[Route('/empleado/nuevo', name: 'app_ejercicio2_2')]
    public function empleadoNuevo(): Response
    {
        return $this->render('ejercicio2/empleado_nuevo.html.twig', [
            'controller_name' => 'Ejercicio2Controller',
        ]);
    }
    #[Route('/empleado/{id}', name: 'app_ejercicio2_1', requirements: ['id' => '\d+'])]
    public function empleado(int $id): Response
    {
        $lista = $this->listado();

        return $this->render('ejercicio2/empleado.html.twig', [
            'controller_name' => 'Ejercicio2Controller',
            'empleado' => $lista[$id],
            'id' => $id,
        ]);
    }

    public function listado(): array{
        $listaEmpleados = [
            1 => ['nombre' => "Saul", 'edad' => 19],
            2 => ['nombre' => "Carlos", 'edad' => 20],
            3 => ['nombre' => "Alejandro", 'edad' => 25]
        ];

        return $listaEmpleados;
    }


}
