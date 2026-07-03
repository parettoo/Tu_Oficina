<?php
include_once('conexion.php');

$admin = isset($_POST['admin']) ? $_POST['admin'] : '';
$visita = isset($_POST['visita']) ? $_POST['visita'] : '';
$pass = md5($_POST['pass']);

if (isset($_POST['admin'])) {
	$usuario = $_POST['admin'];
}elseif (isset($_POST['visita'])) {
	$usuario = $_POST['visita'];
}

$usuario = mysqli_real_escape_string($conexion, $usuario);
$pass = mysqli_real_escape_string($conexion, $pass);


$consulta = "SELECT * FROM personal WHERE Rut = '$usuario' AND contraseña = '$pass'";



$ejecutar = @mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

$personal = mysqli_fetch_array($ejecutar);

$resul = mysqli_num_rows($ejecutar);

if ($resul > 0) {
		session_start();

		$_SESSION['activo'] = true;
		$_SESSION['usuario'] = $personal['Nombre'].' '.$personal['Apellido'];
		$_SESSION['cargo'] = $personal['Cargo'];

		if ($personal['Cargo'] == 'Admin') {
			header("Location:../Admin/principalAdmin.php");

		}else if ($personal['Cargo'] == 'Visita') {
			header("Location:../visita/principalVisita.php");

		}

}else{

	if ($usuario == $_POST['admin']) {
		header("Location:../Admin/login_Admin.php?error=si");
	}else if ($usuario == $_POST['visita']) {
		header("Location:../visita/login_visita.php");
	}	
} 

?>