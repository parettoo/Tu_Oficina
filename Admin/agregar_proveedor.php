<?php
include ('../archivos/sesion.php');
include ('../archivos/conexion.php');

error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING);

if ($_GET['agrega']=='si') {
    echo "<script lenguaje='javascript'>alert('Proveedor sin información, favor agregar a sistema');</script>";
    echo "<script language='JavaScript'>top.location.href='agregar_proveedor.php';</script>";
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"/>
        <title>Agregar proveedor</title>
        <link rel="stylesheet" href="../estilo.css"/>
    </head>
    <body>

        <div class="contenedor">
            <div class= "encabezado">
            <div class="izq">
        
            <p>Bienvenido/a:<br><?php echo $_SESSION["usuario"]; ?></p>

            </div>
        </div>
        <br><h1 align="center">GESTIÓN DE PROVEEDORES</h1>     

            <div class="formulario">
                <form name="registro" method="post" action="" enctype="application/x-www-form-urlencoded">
                    <div class="campo">
                        <label for="codigo">Rut:</label>
                        <input type="text" name="rut" value="<?php echo $_SESSION['Rut']; ?>" required/>
                    </div>

                    
                    <div class="campo">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" required/>
                    </div>

                    <div class="campo">
                        <label for="stock">Dirección:</label>
                        <input type="text" name="direccion" placeholder = "Av/Calle #N° - Comuna" required/>
                    </div>

                    <div class="botones">
                        <input type="submit" name="crear" value="Agregar proveedor"/>
                    </div>
                    <?php
                            if (isset($_POST['crear'])) {

                                $rut = $_POST['rut'];
                                $nombre = $_POST['nombre'];
                                $direccion = $_POST['direccion'];

                                
                                $consulta = "INSERT INTO proveedores (Rut_prov, Nombre_prov, Direccion) VALUES ('$rut', '$nombre', '$direccion')";
                                $ejecutar = mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

                                echo "<script lenguaje='javascript'>alert('Proveedor registrado con éxito');</script>";
                                echo "<script language='JavaScript'>top.location.href='principalAdmin.php';</script>";

                                };
                        ?>
                </form>
            </div>

        </div>
    </body>
</html>