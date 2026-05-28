<?php
session_start();
// Destruye todas las variables de la sesión activa
$_SESSION = array();
session_destroy();

// Lo redirige de regreso al registro inicial vacío
header('Location: registro.html');
exit;