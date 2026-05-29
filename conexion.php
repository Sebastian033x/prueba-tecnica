<?php

$host = "localhost";
$usuario = "root";
$contra = "";
$bd = "bd_prueba";

$conexion = mysqli_connect($host, $usuario, $contra, $bd);

if (!$conexion) {
    die("error " . mysqli_connect_error());
}

