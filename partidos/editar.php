<?php

include '../../config/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM partidos
WHERE id_partido=?";

$stmt = $conexion->prepare($sql);

$stmt->execute([$id]);

$partido = $stmt->fetch();

?>

<form action="actualizar.php"
method="POST">

<input type="hidden"
name="id_partido"
value="<?php echo $partido['id_partido']; ?>">

<input type="datetime-local"
name="fecha"
value="<?php echo $partido['fecha']; ?>">

<br><br>

<input type="text"
name="lugar"
value="<?php echo $partido['lugar']; ?>">

<br><br>

<button type="submit">

Actualizar

</button>

</form>