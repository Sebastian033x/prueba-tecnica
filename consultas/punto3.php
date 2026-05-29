<?php

// Agregar un nuevo registro a la tabla Products

include("../conexion.php");

$sql = "INSERT INTO Products
        (ProductName, UnitPrice, UnitsInStock)
        VALUES
        ('Audifonos', 500, 15)";

if(mysqli_query($conexion, $sql)) {

    echo "Producto agregado correctamente";
} else {

    echo "Error: " . mysqli_error($conexion);
}
