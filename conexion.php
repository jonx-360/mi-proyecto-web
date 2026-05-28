<?php
// ==========================================================================
// CONFIGURACIÓN DE PARÁMETROS DE XAMPP
// ==========================================================================
$host     = 'localhost';
$db       = 'nutricion_db'; // El nombre de la base de datos en tu phpMyAdmin
$user     = 'root';         // Usuario por defecto en XAMPP
$password = '';             // En XAMPP, el root por defecto no tiene contraseña
$charset  = 'utf8mb4';      // Permite guardar e-mails, acentos y caracteres especiales correctamente

// DSN (Data Source Name) define los detalles de la conexión a MySQL
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones avanzadas de configuración para un entorno profesional (PRO)
$options = [
    // 1. Activa el lanzamiento de excepciones si ocurre un error en SQL para poder atraparlo
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    // 2. Hace que los resultados devueltos por MySQL sean arreglos asociativos fáciles de leer en PHP
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    // 3. Desactiva la emulación para asegurar el uso de consultas preparadas reales y nativas
    PDO::ATTR_EMULATE_PREPARES   => false,                  
];

// ==========================================================================
// INTENTO DE CONEXIÓN SEGURO (TRY - CATCH)
// ==========================================================================
try {
    // Creamos la instancia de la conexión con el servidor utilizando las variables
    $pdo = new PDO($dsn, $user, $password, $options);
    
    // NOTA: Si la conexión es exitosa, el código continúa en silencio. 
    // No ponemos un 'echo "Conectado"' aquí para evitar que interfiera con redirecciones futuras.

} catch (\PDOException $e) {
    // Si algo falla (por ejemplo, si el servidor MySQL en XAMPP está apagado),
    // atrapa el error y detiene el sitio con un mensaje claro.
    die("Error crítico: No se pudo conectar a la base de datos de XAMPP. Detalle: " . $e->getMessage());
}
?>