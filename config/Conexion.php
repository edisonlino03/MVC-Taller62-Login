<?php
class Conexion{
    public function conectar(){
        $host = "localhost";
        $dbname = "escuela";
        $user = "root";
        $password = "";

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Error de conexion: " . $e->getMessage());
        }
    }
}
?>
<?php
// Prueba de la conexion
/*
$conexion = new Conexion(); 
$pdo = $conexion->conectar();
if ($pdo) {
    echo "Conexion exitosa";
} else {
    echo "Error en la conexion";
}
*/  
?>