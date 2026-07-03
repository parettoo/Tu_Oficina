<?php
include ('../archivos/conexion.php');

if ($_POST['contrasena1'] == $_POST['contrasena2']) {

	$rut = $_POST['rut'];
	$nombre = $_POST['nombre'];
	$apellido = $_POST['apellido'];
	$cargo = $_POST['cargo'];
	$contraseña = md5($_POST['contrasena2']);

	$consulta = "SELECT * FROM personal WHERE Rut = '$rut'";

	$ejecutar = mysqli_query($conexion, $consulta);
	$result = mysqli_num_rows($ejecutar);

	if ($result > 0) {
		header("Location: crear_personal.php?error=si");
	}else {
		$consulta2 = "INSERT INTO Personal (Rut, Nombre, Apellido, Cargo, Contraseña) VALUES ('$rut', '$nombre', '$apellido', '$cargo', '$contraseña')";

		$ejecutar2 = mysqli_query($conexion, $consulta2) or die ("Error al ejecutar la consulta");

		header("Location: crear_personal.php?valida=si");
	};

	
}else {
	header("Location: crear_personal.php?erronea=si");
};


?>