<?php
include ('../archivos/sesion.php');	
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8"/>
		<title>Modificar producto</title>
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
			<br><h1 align="center">PRODUCTOS EXISTENTES</h1><br>
			<?php
				error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING ^ E_DEPRECATED);
				include('../archivos/conexion.php');

				$consulta="SELECT * FROM productos";
				$ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
			
				echo "<table  width='80%' align='center'><tr>";	         	  
				echo "<th width='10%'>CODIGO PRODUCTO</th>";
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


			<div class="encabezado">
	                <h1>Modificar producto</h1>
	        </div>

	        <div class="formulario">

	            <form name="actualizar" method="post" action="" enctype="application/x-www-form-urlencoded">
	           		<div class="campo">
	               		<p>Para actualizar el stock de un producto ingresa el código del producto y la cantidad que deseas agregar. Para descontar deber ingresar la cantidad anteponiendo el signo menos (-) al número</p><br><br>

	                    <label name="Seleccionar">Ingresa el código del producto que deseas actualizar:</label>
			 			<input name='seleccionar' type="text" required>
	                </div>

	                <div class="campo">
	                    <div class="en-linea izquierdo">
	                        <label>Stock:</label>
	                        <input type="number" name="stock" required/>
	                    </div>

	                    <div class="en-linea">
	                        <label>Stock:</label>
	                        <input type="submit" name="actualiza" value="Actualizar" required/>
	                    </div>
	                </div>

	            </form>
				<?php
					
					if (isset($_POST['actualiza'])) {
						$stock = $_POST['stock'];
						$codigo = $_POST['seleccionar'];
						
						
						$consulta = "SELECT * FROM productos WHERE Cod_producto = $codigo ";
						$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
						$resul = mysqli_num_rows($ejecutar);

						if($resul >0){

							$consulta = "UPDATE productos SET stock = stock+$stock WHERE cod_producto = $codigo";
							$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
							header("Location:mod_producto.php?mod=si");
						}else{
							echo "<script lenguaje='javascript'>alert('El código ingresado no existe');</script>";
							$_GET['mod'] = 'no';
						}
					};
				?>
	            <form name="modificar" method="post" action="" enctype="application/x-www-form-urlencoded">

	                <div class="campo">
	                    <label name="Seleccionar">Ingresa el código del producto que deseas modificar:</label>
			 			<input name='seleccionar' type="text" required>
	                </div>

	                <div class="campo">
	                    <label>Descripción:</label>
	                    <input type="text" name="descripcion" required/>
	                </div>

	                <div class="campo">
	                    <label>Precio:</label>
		                <input type="number" name="precio" required/>
	                </div>

	                <div class="campo">
	                    <label>Proveedor:</label>
		                <input type="text" name="proveedor" placeholder = "Rut con puntos y guion" required/>
	                </div>

	                <div class="botones">
	                    <input type="submit" name="modificar" value="Modificar"/>
					</div>
				</form> 
					<?php
					
					if (isset($_POST['modificar'])) {
						$descripcion = $_POST['descripcion'];
						$codigo = $_POST['seleccionar'];
						$precio = $_POST['precio'];
						$proveedor = $_POST['proveedor'];
						
						$consulta = "SELECT * FROM productos WHERE Cod_producto = $codigo ";
						$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
						$resul = mysqli_num_rows($ejecutar);

						if($resul >0){
							$consulta = "UPDATE productos SET Descripcion = '$descripcion' , Precio = '$precio', Proveedor = '$proveedor' WHERE Cod_producto = '$codigo' ";
							
							$ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");
							header("Location:mod_producto.php?mod=si");
						}
						echo "<script lenguaje='javascript'>alert('El código ingresado no existe');</script>";
						$_GET['mod'] = 'no';	
					}

					if ($_GET['mod']=='si') {
						echo "<script lenguaje='javascript'>alert('Poducto modificado');</script>";
					}
					?>				
			</div>
		</div>
	</body>
</html>