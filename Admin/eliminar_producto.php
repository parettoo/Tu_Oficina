<?php
include ('../archivos/sesion.php');
?>

<!DOCTYPE html> 
<html>
	<head>
		<meta charset="UTF-8"/>
		<title>Eliminar producto</title>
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
					<?php
						echo "<a href=principalAdmin.php><center><img src='../imagenes/home.png'><br>Home<center></a>";
	       			?> 
				</div>
				
				<div class="derecha">
					<a href="../archivos/salir.php?sal=si"><img src="../imagenes/cerrar.png"><br>Salir</a>
				</div>
			</div>
				
			
			<br><h1 align='center'>REGISTROS EXISTENTES</h1><br>
			<?php
				error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING ^ E_DEPRECATED);
				include('../archivos/conexion.php');

				$consulta="SELECT * FROM productos";
				$ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
			
				echo "<table  width='80%' align='center'><tr>";	         	  
				echo "<th width='10%'>CÓDIGO PRODUCTO</th>";
				echo "<th width='20%'>DESCRIPCIÓN</th>";
				echo "<th width='10%'>STOCK</th>";
				echo "<th width='20%'>PRECIO</th>";
				echo "<th width='20%'>PROVEEDOR</th>";
				echo  "</tr>"; 
			
				while($result=mysqli_fetch_array($ejecutar)){	
		          	
		          echo "<tr>";	         	  
				  echo '<td width=10%>'.$result['Cod_producto'].'</td>';
				  echo '<td width=20%>'.$result['Descripcion'].'</td>';
				  echo '<td width=20%>'. $result['Stock'].'</td>';
				  echo '<td width=20%>'.$result['Precio'].'</td>';
				  echo '<td width=20%>'.$result['Proveedor'].'</td>';
				  echo "</tr>";
				}
				echo "</table></br>";
			?>

			<form action="" method="post" align='center'>
			 	<label name="elimina">Ingresa el código del producto a eliminar:</label>
			 	<input name='eliminar-producto' type="text">
			 	<input name='eliminar' type="submit" value="ELIMINAR">
			</form>
			<?php
				if (isset($_POST['eliminar'])) {
					$eliminar = $_POST['eliminar-producto'];

					$consulta="SELECT * FROM productos WHERE Cod_producto = '$eliminar'";
					$ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

					$recupera = mysqli_num_rows($ejecutar);

					if ($recupera > 0) {
						$consulta = "DELETE FROM productos WHERE Cod_producto = '$eliminar'";
						$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

						header("Location:eliminar_producto.php?eliminado=si");
					}else {
						echo "<script lenguaje='javascript'>alert('Código no existente, verificar información');</script>";
					}
				};

				if ($_GET['eliminado'] == 'si') {
					echo "<script lenguaje='javascript'>alert('Producto eliminado');</script>";
				}
			?>
		    	
		</div>
	</body>
</html>		 