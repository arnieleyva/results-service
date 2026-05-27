<?php

include '../../config/database.php';

$sql = "UPDATE partidos SET

fecha=?,
lugar=?

WHERE id_partido=?";

$stmt = $conexion->prepare($sql);

$stmt->execute([

$_POST['fecha'],
$_POST['lugar'],
$_POST['id_partido']

]);

header("Location:index.php");

?>