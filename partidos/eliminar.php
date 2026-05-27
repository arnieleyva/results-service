<?php

include '../../config/database.php';

$id = $_GET['id'];

$sql = "DELETE FROM partidos
WHERE id_partido=?";

$stmt = $conexion->prepare($sql);

$stmt->execute([$id]);

header("Location:index.php");

?>