<?php
include ('../archivos/sesion.php');
?>

<!DOCTYPE html> 
<html>
	<head>
		<meta charset="UTF-8"/>
		<title>Modificar personal</title>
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
			<br><h1 align='center'>REGISTROS EXISTENTES</h1><br>
			<?php
				error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING ^ E_DEPRECATED);
				include('../archivos/conexion.php');

				$consulta="SELECT * FROM personal";
				$ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");;
			
				echo "<table  width='80%' align='center'><tr>";	         	  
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


			<div class="encabezado">
	            <h1>Modificar personal</h1>
	        </div>

	        <div class="formulario">
	            <form method="post" action="" enctype="application/x-www-form-urlencoded">

	                <div class="campo">
	                    <label name="Seleccionar">Ingresa el Rut del registro a modificar:</label>
			 			<input name='seleccionar' type="text" placeholder = "Rut sin puntos ni guion" required>
	                </div>

	                <div class="campo">
	                    <div class="en-linea izquierdo">
	                        <label for="nombre">Nombre:</label>
	                        <input type="text" name="nombre" required/>
	                    </div>

	                    <div class="en-linea">
	                        <label for="apellido">Apellido:</label>
	                        <input type="text" name="apellido" required/>
	                    </div>
	                </div>

	                <div class="campo">
	                    <label for="cargo">Cargo:</label>
		                <select name="cargo" required/>
		                    <option>Admin</option>
		                    <option>Visita</option>
	                    </select>
	                </div>

	                <div class="botones">
	                    <input type="submit" name="modificar" value="Modificar"/>
					</div>
				</form>
				<?php
				    	
					if (isset($_POST['modificar'])) {

						$seleccionar = $_POST['seleccionar'];
						$consulta = "SELECT * FROM personal WHERE Rut = $seleccionar";
						$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
						$recupera = mysqli_num_rows($ejecutar);

						if ($seleccionar == '180332403') {
							echo "<script lenguaje='javascript'>alert('Admin general no puede ser modificado');</script>";
						}else if ($recupera > 0) {
							$nombre = $_POST['nombre'];
							$apellido = $_POST['apellido'];
							$cargo = $_POST['cargo'];
							$consulta = "UPDATE personal SET Nombre = '$nombre', Apellido = '$apellido', Cargo = '$cargo' WHERE Rut = '$seleccionar'";
							$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

							header("Location:mod_personal.php?mod=si");
						}else {
							echo "<script lenguaje='javascript'>alert('Rut no existente');</script>";
							$_GET['mod']='no';
						}
							
					};
						 
					if ($_GET['mod']=='si') {
					 	echo "<script lenguaje='javascript'>alert('Usuario modificado');</script>";
					}
				?>
			</div>
		</div>
	</body>
</html>		