<!DOCTYPE html> 
<html>
<head>
<meta charset="UTF-8">
<title>Tu Oficina S.A</title>
<link rel="stylesheet" href="../estilo.css">

</head>
<BODY background="../imagenes/fondo4.jpg"> 
<?php
    error_reporting(E_ALL  ^  E_NOTICE  ^  E_WARNING);
    if($_GET['error']=='si'){
        echo "<script lenguaje='javascript'>alert('Datos invalidos, intentalo nuevamente');</script>";
    };
?>
<br>
<br>
<center><h1> Iniciar Administrador </h1></center>
</br>
</br>
<br>
<br>	
<form action ="../archivos/validar.php" method= "POST" > 
<center>    
    <fieldset>       
       <center> <h3>Iniciar</h3></center>
		<p>
                    <input type = "text" name = "admin" placeholder = "Rut sin puntos ni guion" required>
                </p> 
                <p>
                    <input type = "password" name = "pass" placeholder = "Contraseña" required>
                </p> 
                <p>
                 <input type="reset" value="Limpiar">  <input  type = "submit" value = "Entrar"> 
                   
                </p>               
                <p>
				</p>
</fieldset>
</center>
</form>	
<br>
<br>
<br>
<center><a class="modulos" href = "../index.php"><img src="../imagenes/home.png"><br>Volver</a></center>
</body>
</html>