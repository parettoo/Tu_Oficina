<?php
include ('../archivos/sesion.php');
?>

<!DOCTYPE html> 
<html>
	<head>
		<meta charset="UTF-8"/>
		<title>Eliminar Usuario</title>
		<link type="text/css" href="../estilo.css" rel="stylesheet">
		<link type="text/css" href="../estilos2.css" rel="stylesheet">

	</head>

	<body>
		<div class="contenedor">
		<div class= "encabezado">
			<div class="izq">
			
				<p>Bienvenido/a:<br><?php echo $_SESSION["usuario"]; ?></p>

			</div>

			<div class="centro">
				<a href=principalAdmin.php><center><img src='../imagenes/home.png'><br>Home<center></a>
			</div>
				
			<div class="derecha">
				<a href="../archivos/salir.php?sal=si"><img src="../imagenes/cerrar.png"><br>Salir</a>
			</div>
		</div>
		
		
		<br><br><h1 align='center'>REGISTROS EXISTENTES</h1><br>
		<?php
			error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING ^ E_DEPRECATED);

			include('../archivos/conexion.php');

			$consulta="SELECT * FROM personal";
			$ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
		
			echo "<table  width='80%' align='center' class='tabla'><tr>";	         	  
			echo "<th width='20%'>RUT</th>";
			echo "<th width='20%'>NOMBRE</th>";
			echo "<th width='20%'>APELLIDO</th>";
			echo "<th width='20%'>CARGO</th>";
			echo  "</tr>"; 
		
			while($result=mysqli_fetch_array($ejecutar)){	
	          	
	          echo "<tr>";	         	  
			  echo '<td width=20%>'.$result['Rut'].'</td>';
			  echo '<td width=20%>'.$result['Nombre'].'</td>';
			  echo '<td width=20%>'. $result['Apellido'].'</td>';
			  echo '<td width=20%>'.$result['Cargo'].'</td>';
			  echo "</tr>";
			}
			echo "</table></br>";
		?>

		<form action="" method="post" align='center'>
			<label name="elimina">Ingresa el Rut del personal a eliminar:</label>
			<input name='eliminar-personal' type="text">
			<input name='eliminar' type="submit" value="ELIMINAR">
		</form>
		<?php
			 if (isset($_POST['eliminar'])) {
				$eliminar = $_POST['eliminar-personal'];
				if ($eliminar == '180332403') {
				echo "<script lenguaje='javascript'>alert('Admin general no puede ser eliminado');</script>";
			}else{
				$consulta = "DELETE FROM personal WHERE Rut = '$eliminar'";
				$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

				header("Location:eliminar_personal.php?eliminado=si");
			}
			};
			
			if ($_GET['eliminado']=='si') {
				echo "<script lenguaje='javascript'>alert('Cuenta de usuario eliminada');</script>";
			};
		?>
		    	
		</div>
	</body>
</html>		 