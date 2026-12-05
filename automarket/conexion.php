<?php
function conectarDB(){
    $host = "localhost";
    $dbname = "autolote";
    $usuario = "root";
    $password = "";

    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $conexion = new PDO($dsn, $usuario, $password);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        die("Error critico de conexion: " . $e->getMessage());
    }
}
?>