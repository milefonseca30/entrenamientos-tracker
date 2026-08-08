<?php
//Traemos conexión
require 'conexion.php';

//Recibimos el JSON de texto que nos va a mandar el FrontEnd
$json_recibido = file_get_contents('php://input');

//Traducimos ese JSON a un formato que PHP entienda (un arreglo)
$datos = json_decode($json_recibido, true);

//armamos la instrucción SQL con signos de interrogación por seguridad
$query_insert = "INSERT INTO entrenamientos (fecha, tipo_entrenamiento, distancia_km, duracion_minutos, nivel_energia)
                 VALUES (?, ?, ?, ?, ?)";
//preparamos y ejecutamos la instrucción rellenando signos de interrogación
$stmt = $db->prepare($query_insert);
$stmt->execute([
    $datos['fecha'],
    $datos['tipo_entrenamiento'],
    $datos['distancia_km'],
    $datos['duracion_minutos'],
    $datos['nivel_energia']
]);

//respondemos con un JSON de éxito 
header('Content-Type: application/json');
echo json_encode(["mensaje" => "Entrenamiento guardado con éxito!"]);
?>