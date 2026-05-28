<?php
// Iniciamos la sesión para poder recordar al usuario en las siguientes páginas
session_start();

// Incluimos la conexión segura PDO
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recolectamos y limpiamos los datos del formulario
    $nombre   = trim($_POST['nombre']);
    $edad     = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT);
    $peso     = filter_input(INPUT_POST, 'peso', FILTER_VALIDATE_FLOAT);
    $estatura = filter_input(INPUT_POST, 'estatura', FILTER_VALIDATE_FLOAT);

    // Validación: Verificar que los datos sean correctos y lógicos
    if (empty($nombre) || !$edad || !$peso || !$estatura) {
        die("Error: Por favor, introduce datos válidos en todos los campos.");
    }

    // Consulta SQL para insertar el nuevo perfil relacional
    $sql = "INSERT INTO usuarios (nombre, edad, estatura, peso) VALUES (:nombre, :edad, :estatura, :peso)";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'   => $nombre,
            ':edad'     => $edad,
            ':estatura' => $estatura,
            ':peso'     => $peso
        ]);
        
        // Obtenemos el ID que MySQL le asignó automáticamente a este usuario
        $nuevo_id = $pdo->lastInsertId();
        
        // Guardamos el ID y el Nombre en la sesión del servidor
        $_SESSION['usuario_id']     = $nuevo_id;
        $_SESSION['usuario_nombre'] = $nombre;
        
        // ¡Listo! Redirigimos automáticamente al cuestionario inicial (index.php)
        header('Location: index.php');
        exit;

    } catch (\PDOException $e) {
        die("Error al registrar el perfil en la base de datos: " . $e->getMessage());
    }

} else {
    header('Location: registro.php');
    exit;
}
?>s