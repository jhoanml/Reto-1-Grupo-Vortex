<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>parqueadero</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<nav>
<a href="index.html">inicio</a>
<a href="almacen--vehiculos.php">almacen</a>
<a href="registrar.php">registrar vehiculo</a>
    
    </nav>

</header>
<div>
<br>
<br>
<br>


<form class="registrar-v" action="insertar--vehiculo.php" method="post">

<label for="nombre">nombre completo</label>
<br>
<input type="text" name="nombre" placeholder="digite su nombre completo">
<br>
<label for="documento">documento(sin puntos)</label>
<br>
<input type="number" name="documento" placeholder="digite su documento">
<br>

<label for="num_contact">numero de contacto</label>
<br>
<input type="number" name="num_contact" placeholder="numero de contacto">
<br>

<label for="informacion">descripcion del vehiculo</label>
<br>
<input type="text" name="informacion" placeholder="descripcion del vehiculo">

<br>
<label for="placa">placa del vehiculo</label>
<br>
<input type="text"name="placa" placeholder="placa del vehiculo">

<br>
<label for="tipo ">tipo de vehiculo</label>
<br>
<select name="tipo_vehiculo" id="tipo_vehiculo">

<option value="#">seleccionar tipo de vehiculo</option>
<option value="carro">carro</option>
<option value="moto">moto</option>
<option value="camion">camion</option>
<option value="escalera">escalera</option>
<option value="bus">bus</option>

</select>
<br>

<label for="hora_ingreso">hora de ingreso</label>
<br>
<input type="time"name="hora_ingreso" >
<br>
<input type="submit" value="enviar" >



</form>

</div>


</body>
</html>