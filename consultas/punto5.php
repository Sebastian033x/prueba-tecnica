<?php

// Consulta la cantidad de Orders agrupadas por ciudad.

include("../conexion.php");

$sql = "SELECT 
            ShipCity,
            COUNT(OrderID) AS CantidadOrders
        FROM Orders
        GROUP BY ShipCity
        HAVING COUNT(OrderID) > 5";

$resultado = mysqli_query($conexion, $sql);

echo "<h2>Punto 5</h2>";

while($fila = mysqli_fetch_assoc($resultado)) {

    echo "Ciudad: " . $fila['ShipCity'] . "<br>";
    echo "Cantidad Orders: " . $fila['CantidadOrders'] . "<br><hr>";
}

?>