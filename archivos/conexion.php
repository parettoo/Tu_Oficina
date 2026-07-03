<?php

global $conexion;
$conexion = mysqli_connect("localhost", "root", "") or die ("Error de conexión");

mysqli_set_charset($conexion, "utf8");

mysqli_select_db($conexion, "tu_oficina") or die ("Base de datos no encontrada");

?>