<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/rrhh')]
final class Ejercicio4Controller extends AbstractController
{

//Ejercicio 4 · Prefijo de rutas y catálogo
//Implementa, bajo un mismo prefijo /rrhh definido a nivel de clase (de forma que no tengas que repetirlo en
//cada ruta por separado), un pequeño catálogo de empleados con tres páginas que convivan sin chocar entre sí:
//• Un listado completo en /rrhh/empleados.
//• Un listado filtrado por departamento en /rrhh/empleados/departamento/{nombre} (por ejemplo,
///rrhh/empleados/departamento/ventas).
//• El detalle de un empleado por su identificador numérico en /rrhh/empleados/{id}.

    #[Route('/empleados', name: 'app_ejercicio4')]
    public function index(): Response
    {
        $listaEmpleados = $this->listado();
        return $this->render('ejercicio4/empleados.html.twig', [
            'controller_name' => 'Ejercicio4Controller',
            'listaEmpleados' => $listaEmpleados,
        ]);
    }

    #[Route('/empleado/{id}', name: 'app_ejercicio4_1', requirements: ['id' => '\d+'])]
    public function detalleEmpleado(int $id): Response
    {

        $listaEmpleados = $this->listado();

        if(isset($listaEmpleados[$id])) {
            return $this->render('ejercicio4/empleado.html.twig', [
                'controller_name' => 'Ejercicio4Controller',
                'empleado' => $listaEmpleados[$id],
                'id' => $id,
            ]);
        }

        return new Response("No se encuentra esa posición en el array");

    }

    public function listado(): array{
        $listaEmpleados = [
            1 => ['nombre' => "Saul", 'edad' => 19, 'departamento' => 'ventas'],
            2 => ['nombre' => "Carlos", 'edad' => 20, 'departamento' => 'ventas'],
            3 => ['nombre' => "Alejandro", 'edad' => 25, 'departamento' => 'recursos']
        ];

        return $listaEmpleados;
    }

//empleados/departamento/{nombre} (por ejemplo,
///rrhh/empleados/departamento/ventas)
    #[Route('/empleado/departamento/{nombre}', name: 'app_ejercicio4_4')]
    public function empleadosFil(string $nombre): Response
    {

        $listaEmpleados = $this->listado();
        $listaFiltrada = [];

        foreach ($listaEmpleados as $empleado) {
            if($empleado['departamento'] == $nombre) {
                array_push($listaFiltrada, $empleado);
            }
        }
            return $this->render('ejercicio4/empleadosFil.html.twig', [
                'controller_name' => 'Ejercicio4Controller',
                'empleados' => $listaFiltrada,
            ]);




    }


}
