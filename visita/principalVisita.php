<?php
include ('../archivos/sesion.php');
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"/>
        <title>Visita</title>
        <link rel="stylesheet" href="../estilo.css"/>
    </head>
    <body>
        
        <div class="contenedor">
            <h1 align="center">CUENTA DE VISITANTE</h1>
            <div class= "encabezado">
                <div class="izq">
            
                    <p>Bienvenido/a:<br><?php echo $_SESSION["usuario"]; ?></p>

                </div>
                
                <div class="derecha">
                    <a href="../archivos/salir.php?sal=si"><img src="../imagenes/cerrar.png"><br>Salir</a>
                </div>
                <br><h2 align="center">CONTROL DE PRODUCTOS</h2><br>
            </div>
                
            <div>
                <table align="center" class="tabla">
                    <tr height="150">
                    <td width="200"><center><a class="modulos" href="listar.php"><img src="../imagenes/listar.png"></a>
                    <br><br><br>Listar productos
                    <td></center>
                    </tr>
                </table>

            </div>
        </div>
        
    </body>
</html>