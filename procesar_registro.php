<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if (empty($nombre) || empty($correo)) {
        die("Por favor, rellena todos los campos del formulario.");
    }

    try {
        // 1. Insertamos o buscamos al usuario en la base de datos de XAMPP
        $sql = "INSERT INTO usuarios (nombre, correo) VALUES (:n, :c) 
                ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), nombre=:n";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':n' => $nombre, ':c' => $correo]);
        
        // Recuperamos el ID asignado
        $usuario_id = $pdo->lastInsertId();

        // 2. Guardamos los datos en la sesión global para personalizaciones futuras
        $_SESSION['usuario_id'] = $usuario_id;
        $_SESSION['usuario_nombre'] = $nombre;

        // 3. Redirección automática inmediata al Cuestionario de Pasos
        header('Location: index.php');
        exit;

    } catch (\PDOException $e) {
        die("Error crítico al procesar el registro: " . $e->getMessage());
    }
} else {
    header('Location: registro.html');
    exit;
}
?>