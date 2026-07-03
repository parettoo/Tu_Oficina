<?php
include ('../archivos/sesion.php');
?>

<!DOCTYPE html> 
<html>
    <head>
        <meta charset="UTF-8"/>
        <title>Proveedores</title>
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
                    <a href=principalAdmin.php><img src='../imagenes/home.png'><br>Home</a>
                </div>
                
                <div class="derecha">
                    <a href="../archivos/salir.php?sal=si"><img src="../imagenes/cerrar.png"><br>Salir</a>
                </div>
            </div>
                
            
            <br><h1 align='center'>INFORMACIÓN DE PROVEEDORES</h1><br>
            <?php
                include('../archivos/conexion.php');

                $consulta="SELECT * FROM proveedores";
                $ejecutar=mysqli_query($conexion, $consulta) or die ("Error al ejecutar la consulta");

                echo "<table  width='80%' align='center'><tr>";               
                echo "<th width='10%'>RUT</th>";
                echo "<th width='20%'>NOMBRE</th>";
                echo "<th width='10%'>DIRECCIÓN</th>";
                echo  "</tr>"; 
            
                while($result=mysqli_fetch_array($ejecutar)){    
                    
                  echo "<tr>";                
                  echo '<td width=10%>'.$result['Rut_prov'].'</td>';
                  echo '<td width=20%>'.$result['Nombre_prov'].'</td>';
                  echo '<td width=20%>'.$result['Direccion'].'</td>';
                  echo "</tr>";
                }
                 echo "</table></br>";
            ?>
                
        </div>
    </body>
</html> 