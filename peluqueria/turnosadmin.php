<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* ACEPTAR */
if(isset($_GET['aceptar'])){
    $id = $_GET['aceptar'];

    mysqli_query($conn,
        "UPDATE turnos SET estado='aceptado'
         WHERE id_turno=$id");

    $sql = "SELECT clientes.telefono, clientes.nombre
            FROM turnos
            JOIN clientes
            ON turnos.id_cliente=clientes.id_cliente
            WHERE id_turno=$id";

    $res = mysqli_query($conn,$sql);
    $fila = mysqli_fetch_assoc($res);

    $numero = $fila['telefono'];

    $texto = urlencode(
        "Hola ".$fila['nombre']." \n\n".
        "Tu turno fue ACEPTADO \n".
        "Te esperamos en matrix, España 187"
    );

    header("Location:https://wa.me/$numero?text=$texto");
    exit();
}

/* CANCELAR */
if(isset($_GET['cancelar'])){
    $id = $_GET['cancelar'];

    mysqli_query($conn,
        "UPDATE turnos SET estado='cancelado'
         WHERE id_turno=$id");

    $sql = "SELECT clientes.telefono, clientes.nombre
            FROM turnos
            JOIN clientes
            ON turnos.id_cliente=clientes.id_cliente
            WHERE id_turno=$id";

    $res = mysqli_query($conn,$sql);
    $fila = mysqli_fetch_assoc($res);

    $numero = $fila['telefono'];

    $texto = urlencode(
        "Hola ".$fila['nombre']." 👋\n\n".
        "Tu turno fue CANCELADO ❌"
    );

    header("Location:https://wa.me/$numero?text=$texto");
    exit();
}

/* ELIMINAR */
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];

    mysqli_query($conn,
        "DELETE FROM turnos
         WHERE id_turno=$id");

    header("Location: turnosadmin.php");
    exit();
}

/* GUARDAR EDICION */
if(isset($_POST['guardar'])){
    $id = $_POST['id_turno'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    mysqli_query($conn,
        "UPDATE turnos
         SET fecha='$fecha',
             hora='$hora'
         WHERE id_turno=$id");

    header("Location: turnosadmin.php");
    exit();
}

/* CARGAR PARA EDITAR */
$editar = null;

if(isset($_GET['editar'])){
    $id = $_GET['editar'];

    $res = mysqli_query($conn,
        "SELECT * FROM turnos
         WHERE id_turno=$id");

    $editar = mysqli_fetch_assoc($res);
}

$sql = "SELECT turnos.*, clientes.nombre
        FROM turnos
        JOIN clientes
        ON turnos.id_cliente=clientes.id_cliente
        ORDER BY fecha,hora";

$resultado = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin</title>

<style>
body{
    font-family:Arial;
    background:#111;
    color:white;
    padding:30px;
}

h1{
    text-align:center;
    color:#d71920;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:30px;
    background:#222;
}

th,td{
    padding:15px;
    text-align:center;
    border:1px solid #444;
}

th{
    background:#d71920;
}

a{
    padding:8px 12px;
    color:white;
    text-decoration:none;
    border-radius:6px;
    margin:2px;
    display:inline-block;
}

.ok{background:green;}
.no{background:red;}
.edit{background:orange;}
.del{background:#555;}

form{
    margin:30px auto;
    width:400px;
    text-align:center;
    background:#222;
    padding:20px;
    border-radius:12px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
}

button{
    width:100%;
    padding:12px;
    background:#d71920;
    color:white;
    border:none;
    cursor:pointer;
}

.logout{
    display:block;
    width:200px;
    margin:20px auto;
    text-align:center;
    background:#d71920;
    padding:15px;
}
</style>
</head>
<body>

<h1>Panel Admin - Turnos</h1>

<?php if($editar){ ?>
<form method="POST">
<h2>Editar turno</h2>

<input type="hidden"
name="id_turno"
value="<?php echo $editar['id_turno']; ?>">

<input type="date"
name="fecha"
value="<?php echo $editar['fecha']; ?>"
required>

<input type="time"
name="hora"
value="<?php echo $editar['hora']; ?>"
required>

<button name="guardar">
Guardar cambios
</button>
</form>
<?php } ?>

<table>
<tr>
<th>Cliente</th>
<th>Fecha</th>
<th>Hora</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>
<tr>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['fecha']; ?></td>
<td><?php echo $fila['hora']; ?></td>
<td><?php echo $fila['estado']; ?></td>
<td>
<a class="ok"
href="?aceptar=<?php echo $fila['id_turno']; ?>">Aceptar</a>

<a class="no"
href="?cancelar=<?php echo $fila['id_turno']; ?>">Cancelar</a>

<a class="edit"
href="?editar=<?php echo $fila['id_turno']; ?>">Editar</a>

<a class="del"
href="?eliminar=<?php echo $fila['id_turno']; ?>">Eliminar</a>
</td>
</tr>
<?php } ?>
</table>

<a href="logout.php" class="logout">
Cerrar sesión
</a>

</body>
</html>