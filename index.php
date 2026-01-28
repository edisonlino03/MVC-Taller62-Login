<?php
session_start();

require_once __DIR__ . '/controlador/loginControlador.php';
require_once __DIR__ . '/controlador/AlumnoControlador.php';

$loginControlador= new LoginControlador();
$alumnoControlador= new AlumnoControlador();

$accion= $_GET['accion'] ?? 'login';

switch ($accion) {
    case 'inicio':
        require_once 'vista/layout/header.php';
        echo '<div class="container mt-5"> <h2 class="text-center">Bienvenido al Sistema de Gestion de Alumnos </h2> </div>';
        require_once 'vista/layout/footer.php';
        break;
    
    case 'login':
        $loginControlador->login();
        break;
    
    case 'registrarAlumno':
        include 'vista/registrarAlumno.php';
        break;

    case 'guardarAlumno':
         $alumnoControlador->guardarAlumno();
        break;

    case 'reporte':
        $alumnoControlador->consultar();
        break;

    case 'logout':
        $loginControlador->logout();
        break;    
   
    default:
        $loginControlador->mostrarFormulario();
        break;
}

