



<?php
include "conexion.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $query = mysqli_query($conexion, "SELECT * FROM vehiculos WHERE id = '$id'");
    $local = mysqli_fetch_assoc($query);

    
    $update = mysqli_query($conexion, "UPDATE vehiculos SET estado = 'reclamado' WHERE id = '$id'");
    



    
}
 "<script 
            window.location.href = '../contactenos.php'; 
              </script>";

?>
