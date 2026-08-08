<?php
try { //El código que queremos intentar ejecutar
//PDO: php data objects, traductor universal- abre conexión con new
//Dice: quiero usar motorSQLite y archivo donde se guarda es entrenamientos
//si no existe lo crea
    $db = new PDO('sqlite:entrenamientos.sqlite');

//Esta linea dice si te equivocas en las consultas SQL, avisa que algo está mal 
//Si algo está mal accede a catch
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);

    //INSTRUCCIÓN de SQL en una variable de texto
    $query = "CREATE TABLE IF NOT EXISTS entrenamientos(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        fecha DATE,
        tipo_entrenamiento VARCHAR(50),
        distancia_km DECIMAL(5,2),
        duracion_minutos INT,
        nivel_energia INT
    )";
    //Pedimos a PDO uqe ejecute instrucción en la base de datos
    $db->exec($query);

} catch(Exception $e){ //Código que se ejecuta si algo sale mal 
    echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
}
?>