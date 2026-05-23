<?php
session_start();
include("conexion.php");

if(isset($_POST['login'])){

    $telefono = $_POST['telefono'];
    $password = $_POST['password'];

    // admin
    if($telefono == "admin@gmail.com" && $password == "1234"){
        $_SESSION['admin'] = true;
        header("Location: turnosadmin.php");
        exit();
    }

    $sql = "SELECT * FROM clientes WHERE telefono='$telefono'";
    $resultado = mysqli_query($conn,$sql);

    if(mysqli_num_rows($resultado)>0){

        $fila = mysqli_fetch_assoc($resultado);

        if(password_verify($password,$fila['password'])){

            $_SESSION['id_cliente']=$fila['id_cliente'];
            $_SESSION['nombre']=$fila['nombre'];

            header("Location: inicio.php");
            exit();

        }else{
            $error="Contraseña incorrecta";
        }

    }else{
        $error="Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login | DVBeaber</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:
linear-gradient(rgba(180,0,0,.45), rgba(120,0,0,.55)),
url('matrix.png') center/cover no-repeat;
}

.box{
width:380px;
padding:40px;
background:rgba(0,0,0,.60);
backdrop-filter:blur(18px);
border-radius:22px;
text-align:center;
color:white;
}

input{
width:100%;
padding:16px;
margin:12px 0;
border:none;
border-radius:12px;
background:rgba(255,255,255,.15);
color:white;
}

button{
width:100%;
padding:16px;
margin-top:10px;
border:none;
border-radius:12px;
background:#d71920;
color:white;
font-weight:bold;
cursor:pointer;
}
</style>
</head>
<body>

<div class="box">

<h2>Iniciar Sesión</h2>

<?php if(isset($error)) echo $error; ?>

<form method="POST">
<input type="text" name="telefono" placeholder=" WhatsApp" required>
<input type="password" name="password" placeholder=" Contraseña" required>
<button name="login">Ingresar</button>
</form>

<br>
<a href="registro.php" style="color:white;">Crear cuenta</a>

</div>
</body>
</html>