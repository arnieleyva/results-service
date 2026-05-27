<?php

include '../../config/database.php';

$sql = "INSERT INTO partidos

(equipo_local,equipo_visitante,
fecha,lugar,estado)

VALUES(?,?,?,?,?)";

$stmt = $conexion->prepare($sql);

$stmt->execute([

$_POST['equipo_local'],
$_POST['equipo_visitante'],
$_POST['fecha'],
$_POST['lugar'],
'Pendiente'

]);

header("Location:index.php");

?>