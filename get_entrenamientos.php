<?php
//traemos conexión a la base de datos
require 'conexion.php';

//Preparamos y ejecutamos la consulta 
$query_select = "SELECT * FROM entrenamientos";
$respuesta = $db->query($query_select);
$historial = $respuesta->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');

echo json_encode($historial);

?>