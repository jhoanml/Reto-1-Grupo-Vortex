<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<header>
<nav >
<a href="index.html">inicio</a>
<a href="almacen--vehiculos.php">almacen</a>
<a href="registrar.php">registrar vehiculo</a>
    
    </nav>

</header>
<div class="tabla--decarros--almacenados">

<table class="tb">

<h1>Lista de vehiculos en el almacen</h1>

<tr>
    <th>Placa</th>
    <th>Propietario</th>
    <th>Documento</th>
    <th>Numero de contacto</th>
    <th>Tipo de vehiculo</th>
    <th>informacion del vehiculo</th>
    <th>Hora de entrada</th>
    <th>Estado</th>
</tr>

   <?php
    include 'conexion.php';

    $query= mysqli_query($conexion, "SELECT * FROM vehiculos");
    while ($consultar= mysqli_fetch_array($query)) {
    ?>

    <tr>
        <td><?php echo $consultar['placa'] ?></td>
        <td><?php echo $consultar['nombre'] ?></td>
       <td><?php echo $consultar['documento'] ?></td>
       <td><?php echo $consultar['num_contact'] ?></td>
        <td><?php echo $consultar['tipo_vehiculo'] ?></td>
        <td><?php echo $consultar['informacion'] ?></td>
        <td><?php echo $consultar['hora_ingreso'] ?></td>

        <td>
            <?php
    if ($consultar['estado'] == 'guardado') {
        echo "<span style='color:orange;'>Guardado</span>";
    } elseif ($consultar['estado'] == 'reclamado') {
        echo "<span style='color:blue;'>reclamado</span>";
    } 
    ?>
        </td>
        <td>
            <a href="liberar--vehiculo.php?id=<?php echo $consultar['id'] ?>" onclick="return confirm('Este vehiculo sera sacado de el deposito')"><button>Entregar</button></a>
        </td>

    </tr>

  <?php 
    }
    ?>


</table>

</div>


</body>
</html>