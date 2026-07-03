<?php
include ('../archivos/sesion.php');
include ('../archivos/conexion.php');
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"/>
        <title>Agregar productos</title>
        <link rel="stylesheet" href="../estilo.css"/>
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

                    error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING);
                ?> 
            </div>
            
            <div class="derecha">
                <a href="../archivos/salir.php?sal=si"><img src="../imagenes/cerrar.png"><br>Salir</a>
            </div>
        </div>
        <br><h1 align="center">GESTIÓN DE PRODUCTOS</h1>     

            <div class="formulario">
                <form name="registro" method="post" action="" enctype="application/x-www-form-urlencoded">
                    <div class="campo">
                        <label for="codigo">Código del producto:</label>
                        <input type="text" name="codigo" required/>
                    </div>

                    
                    <div class="campo">
                        <label for="nombre">Descripción:</label>
                        <input type="text" name="descripcion" required/>
                    </div>

                    <div class="campo">
                        <label for="stock">Stock:</label>
                        <input type="number" name="stock" required/>
                    </div>
                    

                    <div class="campo">
                        <label for="precio">Precio:</label>
                        <input type="number" name="precio" required/>
                    </div>

                    <div class="campo">
                        <label for="proveedor">Proveedor:</label>
                        <input type="text" name="proveedor" placeholder = "Rut con puntos y guion" required/>
                    </div>

                    <div class="botones">
                        <input type="submit" name="crear" value="Agregar producto"/>
                    </div>
                        <?php
                            if (isset($_POST['crear'])) {

                                $codigo = $_POST['codigo'];
                                $nombre = $_POST['descripcion'];
                                $stock = $_POST['stock'];
                                $precio = $_POST['precio'];
                                $proveedor = $_POST['proveedor'];

                                $consulta = "SELECT * FROM productos WHERE Cod_producto = '$codigo'";

                                $ejecutar = mysqli_query($conexion, $consulta);
                                $result = mysqli_num_rows($ejecutar);

                                if ($result > 0) {
                                    echo "<script lenguaje='javascript'>alert('Ya existe un producto asociado al codigo ingresado, intenta nuevamente');</script>";
                                }else{
                                    $consulta = "INSERT INTO productos (Cod_producto, Descripcion, Stock, Precio, Proveedor) VALUES ('$codigo', '$nombre', '$stock', '$precio', '$proveedor')";
                                    $ejecutar = mysqli_query($conexion, $consulta);

                                    echo "<script lenguaje='javascript'>alert('Producto ingresado con éxito');</script>";
                                    $consulta = "SELECT * FROM proveedores WHERE Rut_prov = '$proveedor'";
                                    $ejecutar = mysqli_query($conexion, $consulta);
                                    $result = mysqli_num_rows($ejecutar);

                                    if ($result == 0) {
                                        $_SESSION['Rut'] = $proveedor;
                                        echo "<script language='JavaScript'>top.location.href='agregar_proveedor.php?agrega=si';</script>";
                                    }
                                };
                            };
                        ?>
                </form>
            </div>

        </div>
    </body>
</html>