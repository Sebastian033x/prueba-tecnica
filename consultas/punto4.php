<?php

// Actualizar un registro en la tabla products

include("../conexion.php");

$sql = "UPDATE Products
        SET UnitPrice = 200
        WHERE ProductID = 1";

if(mysqli_query($conexion, $sql)) {

    echo "Producto actualizado correctamente";
} else {

    echo "Error: " . mysqli_error($conexion);
}
