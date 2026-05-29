<?php

// Consulta de Orders que no tienen OrderDetails

include("../conexion.php");

$sql = "SELECT o.OrderID
        FROM Orders o
        LEFT JOIN OrderDetails od
            ON o.OrderID = od.OrderID
        WHERE od.OrderID IS NULL";

$resultado = mysqli_query($conexion, $sql);

echo "<h2>Consulta de orders sin order details</h2>";

while($fila = mysqli_fetch_assoc($resultado)) {

    echo "Order sin detalle: " . $fila['OrderID'] . "<br>";
}