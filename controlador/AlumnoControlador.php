<?php
require_once __DIR__ . '/../modelo/AlumnoModelo.php';

class AlumnoControlador{
    public function consultar(){
        $alumnoModelo= new AlumnoModelo();
        $alumnos= $alumnoModelo->obtenerTodos();

        if($alumnos){
             $cantidad= count($alumnos);
        }else{
            $cantidad=0;
        }

        require_once __DIR__ . '/../vista/listadoAlumnos.php';
    }

    public function guardarAlumno(){

        if(empty($_POST['cedula']) || empty($_POST['nombres']) || empty($_POST['apellidos'])){
            $error = "Debe completar los campos obligatorios (Cédula, Nombres y Apellidos)";
            require_once __DIR__ . '/../vista/registrarAlumno.php';
            return;
        }

        $alumno = array();
        $alumno['cedula']=$_POST['cedula'];
        $alumno['nombres']=$_POST['nombres'];
        $alumno['apellidos']=$_POST['apellidos'];
        $alumno['correo']=$_POST['correo'];
        $alumno['telefono']=$_POST['telefono'];
        $alumno['fechaNacimiento']=$_POST['fechaNacimiento'];

        $modelo= new AlumnoModelo();
        $cantReg= $modelo->guardarAlumno($alumno);

        if($cantReg){
            header("Location: index.php?accion=registrarAlumno&ok=1");
            exit;
        }else{
            $error = "Error al guardar los datos";
            require_once __DIR__ . '/../vista/registrarAlumno.php';
        }
    }

    public function mostrarFormulario($error=''){
        require_once __DIR__ . '/../vista/registrarAlumno.php';
    }
}
