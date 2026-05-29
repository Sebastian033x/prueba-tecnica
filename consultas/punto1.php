<?php

// Consulta los campos OrderID, ProductName y UnitPrice  

include("../conexion.php");

$sql = "SELECT 
            od.OrderID,
            od.UnitPrice,
            p.ProductName
        FROM OrderDetails od
        INNER JOIN Products p
            ON od.ProductID = p.ProductID";

$resultado = mysqli_query($conexion, $sql);

echo "<h1>Consulta de OrderID, Producto y Precio</h1>";

while($fila = mysqli_fetch_assoc($resultado)) {
    echo "OrderID: " . $fila['OrderID'] . "<br>";
    echo "Producto: " . $fila['ProductName'] . "<br>";
    echo "Precio: " . $fila['UnitPrice'] . "<br><hr>";
}