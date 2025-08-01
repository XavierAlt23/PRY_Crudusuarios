<?php

 // Conectar a la base de datos
    require_once '../conexion/db.php';
//recibir datos del formulario post
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $email = $_POST['email'];

    // Validar datos
    if (empty($nombre) || empty($edad) || empty($email)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    try {
        // Preparar la consulta SQL
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, edad, email) VALUES (:nombre, :edad, :email)");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':edad', $edad);
        $stmt->bindParam(':email', $email);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Usuario creado exitosamente.";
        } else {
            echo "Error al crear el usuario.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
//boton volver al index
echo '<br><a href="../index.html" class="btn btn-secondary">Volver al Inicio</a>';
?>