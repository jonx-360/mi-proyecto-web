<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Sistema Nutricional</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

<div class="container">
    <h2>Crear Cuenta de Usuario</h2>
    <p class="descripcion">Ingresa tus datos básicos para personalizar tus recomendaciones nutricionales.</p>
    
    <form action="guardar_usuario.php" method="POST">
        
        <div class="question-block">
            <label class="question-text" for="nombre">Nombre Completo:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej. Emiliano" required 
                   style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; margin-top: 5px;">
        </div>

        <div class="question-block">
            <label class="question-text" for="edad">Edad (años):</label>
            <input type="number" id="edad" name="edad" min="1" max="120" placeholder="Ej. 16" required 
                   style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; margin-top: 5px;">
        </div>

        <div class="question-block">
            <label class="question-text" for="peso">Peso Actual (kg):</label>
            <input type="number" id="peso" name="peso" step="0.1" min="10" max="300" placeholder="Ej. 65.5" required 
                   style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; margin-top: 5px;">
        </div>

        <div class="question-block">
            <label class="question-text" for="estatura">Estatura (metros):</label>
            <input type="number" id="estatura" name="estatura" step="0.01" min="0.5" max="2.5" placeholder="Ej. 1.70" required 
                   style="width: 100%; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; margin-top: 5px;">
        </div>

        <button type="submit" class="btn-submit">Registrar y Continuar</button>
    </form>
</div>

</body>
</html>