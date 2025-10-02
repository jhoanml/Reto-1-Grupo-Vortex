<?php
include "conexion.php";


$nombre = $_POST['nombre'] ?? '';
$documento = $_POST['documento'] ?? '';
$numero = $_POST['num_contact'] ?? '';
$informacion = $_POST['informacion'] ?? '';
$placa = $_POST['placa'] ?? '';
$horaentrada = $_POST['hora_ingreso'] ?? '';
$tipo_vehiculo = $_POST['tipo_vehiculo'] ?? [];

if (is_array($tipo_vehiculo)) {
    $tipo_vehiculo = implode(',', $tipo_vehiculo);
}

$stmt = $conexion->prepare("INSERT INTO vehiculos (placa, nombre, documento, num_contact, informacion, hora_ingreso, tipo_vehiculo) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $placa, $nombre, $documento, $numero, $informacion, $horaentrada, $tipo_vehiculo);

if ($stmt->execute()) {
    echo "Los datos fueron registrados correctamente. <script 
            window.location.href = '../contactenos.php'; 
              </script>";;
} else {
    echo "Error al registrar: " . $conexion->error;
}



$stmt->close();
$conexion->close();
?>