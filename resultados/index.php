<?php

include '../../config/database.php';

$sql = "SELECT resultados.*,

partidos.id_partido

FROM resultados

INNER JOIN partidos
ON resultados.id_partido = partidos.id_partido

ORDER BY resultados.id_resultado DESC";

$stmt = $conexion->prepare($sql);

$stmt->execute();

$resultados = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Resultados</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f4f6f9;
}

/* HEADER */

.header{
background:#001f4d;
color:white;
padding:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

/* CONTENIDO */

.container{
width:95%;
margin:30px auto;
}

/* TOP */

.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

/* BOTONES */

.btn{
padding:10px 15px;
border:none;
border-radius:8px;
color:white;
text-decoration:none;
font-size:14px;
margin-right:5px;
display:inline-block;
transition:0.3s;
}

.btn:hover{
transform:scale(1.05);
}

.btn-primary{
background:#001f4d;
}

.btn-success{
background:#1cc88a;
}

.btn-warning{
background:#f6c23e;
color:black;
}

.btn-danger{
background:#e74a3b;
}

/* TABLA */

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
border-radius:10px;
overflow:hidden;
}

table th{
background:#001f4d;
color:white;
padding:15px;
}

table td{
padding:12px;
border-bottom:1px solid #ddd;
}

/* FOOTER */

.footer{
background:#001f4d;
color:white;
text-align:center;
padding:15px;
margin-top:40px;
}

</style>

</head>

<body>

<div class="header">

<h1>
<i class="fa fa-chart-line"></i>
 Resultados
</h1>

<h3>
Olimpiadas PERU
</h3>

</div>

<div class="container">

<div class="top">

<h2>
Lista de Resultados
</h2>

<div>

<a href="../../panel.php"
class="btn btn-primary">

<i class="fa fa-home"></i>
 Inicio

</a>

<a href="crear.php"
class="btn btn-success">

<i class="fa fa-plus"></i>
 Nuevo Resultado

</a>

</div>

</div>

<table>

<tr>

<th>ID</th>
<th>Partido</th>
<th>Goles Local</th>
<th>Goles Visitante</th>
<th>Acciones</th>

</tr>

<?php foreach($resultados as $resultado){ ?>

<tr>

<td>

<?php echo $resultado['id_resultado']; ?>

</td>

<td>

Partido #<?php echo $resultado['id_partido']; ?>

</td>

<td>

<?php echo $resultado['goles_local']; ?>

</td>

<td>

<?php echo $resultado['goles_visitante']; ?>

</td>

<td>

<a class="btn btn-warning"

href="editar.php?id=<?php echo $resultado['id_resultado']; ?>">

Editar

</a>

<a class="btn btn-danger"

onclick="return confirm('¿Eliminar resultado?')"

href="eliminar.php?id=<?php echo $resultado['id_resultado']; ?>">

Eliminar

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<div class="footer">

© 2026 Olimpiadas PERU

</div>

</body>
</html>