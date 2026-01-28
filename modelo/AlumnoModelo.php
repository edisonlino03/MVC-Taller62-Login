<?php
require_once __DIR__ . '/../config/Conexion.php';

class AlumnoModelo{

    public function obtenerTodos(){
        $conexion= new Conexion();
        $conn= $conexion->conectar();

        $sql='SELECT * FROM alumnos ORDER BY id';
        $stmt= $conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardarAlumno($alumno){
        $conexion= new Conexion();
        $conn= $conexion->conectar();

        $sql='INSERT INTO alumnos(cedula,nombres,apellidos,correo,telefono,fechaNacimiento)
            VALUES (:cedula,:nombres,:apellidos,:correo,:telefono,:fechaNacimiento)';


        $stmt= $conn->prepare($sql);

        return $stmt->execute([
            ':cedula'=>$alumno['cedula'],
            ':nombres'=>$alumno['nombres'],
            ':apellidos'=>$alumno['apellidos'],
            ':correo'=>$alumno['correo'],
            ':telefono'=>$alumno['telefono'],
            ':fechaNacimiento'=>$alumno['fechaNacimiento']
        ]);
    }
}
?>
