<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['id_cliente'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['reservar'])){

    $id_cliente = $_SESSION['id_cliente'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO turnos(id_cliente,fecha,hora)
            VALUES('$id_cliente','$fecha','$hora')";

    if(mysqli_query($conn,$sql)){

        $numero = "5492915099275"; // CAMBIAR

        $texto = urlencode(
            "💈 Nuevo turno solicitado\n".
            "Cliente: ".$_SESSION['nombre']."\n".
            "Fecha: ".$fecha."\n".
            "Hora: ".$hora
        );

        header("Location: https://wa.me/$numero?text=$texto");
        exit();

    }else{
        $mensaje="Error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Turnos | DVBeaber</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
min-height:100vh;
background:
linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
url('matrix.png') center/cover no-repeat;
color:white;
}

header{
padding:20px 50px;
display:flex;
justify-content:space-between;
background:rgba(0,0,0,.7);
}

.logo{
font-size:2rem;
color:#d71920;
font-weight:bold;
}

.logout{
color:white;
text-decoration:none;
padding:10px 20px;
border:1px solid white;
border-radius:8px;
}

.container{
display:flex;
justify-content:center;
align-items:center;
height:85vh;
}

.box{
width:550px;
padding:50px;
background:rgba(255,255,255,.08);
backdrop-filter:blur(18px);
border-radius:25px;
text-align:center;
}

input{
width:100%;
padding:16px;
margin:10px 0;
border:none;
border-radius:12px;
background:rgba(255,255,255,.15);
color:white;
}

button{
width:100%;
padding:18px;
margin-top:20px;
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

<header>
<div class="logo">DVBeaber</div>
<a href="logout.php" class="logout">Cerrar sesión</a>
</header>

<div class="container">
<div class="box">

<h1>Reservar Turno</h1>
<p>Hola <?php echo $_SESSION['nombre']; ?> 👋</p>

<form method="POST">
<label>📅 Fecha</label>
<input type="date" name="fecha" required>

<label>⏰ Hora</label>
<input type="time" name="hora" required>

<button name="reservar">RESERVAR TURNO</button>
</form>

</div>
</div>

</body>
</html>