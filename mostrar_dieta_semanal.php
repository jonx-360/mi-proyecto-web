<?php
/**
 * Sistema de Historial Nutricional - Vista de Recomendaciones Semanales
 * Profesor: Alfredo Romero García
 * Alumno: Jonathan Alberto González Reyes
 */

// 1. Incluir la conexión a la base de datos
// Cambia 'conexion.php' si tu archivo se llama diferente
include_once('conexion.php');

// 2. Detectar de dónde viene el ID del registro
// Revisa si ya existe en tu script actual, o si viene por la URL (?id=...)
$id_final_registro = 0;

if (isset($id_registro) && $id_registro > 0) {
    $id_final_registro = intval($id_registro);
} elseif (isset($_GET['id'])) {
    $id_final_registro = intval($_GET['id']);
}
?>

<div class="recomendaciones-container">
    <h2 class="titulo-seccion">Tu Plan Alimentario de la Semana</h2>
    <p class="subtitulo-seccion">Basado en tus resultados, este es el menú recomendado para cada día:</p>

    <div class="calendario-semanal">
        <?php
        // 3. Validar que tengamos un ID válido antes de consultar
        if ($id_final_registro > 0) {
            
            $sql_semana = "SELECT * FROM detalles_dieta WHERE id_registro = " . $id_final_registro;
            $res_semana = $conexion->query($sql_semana);

            if ($res_semana && $res_semana->num_rows > 0) {
                // Pintar los 7 días de la semana guardados
                while ($dia = $res_semana->fetch_assoc()) {
                    ?>
                    <div class="dia-card">
                        <div class="dia-header">
                            <h4><?php echo htmlspecialchars($dia['dia']); ?></h4>
                        </div>
                        <div class="dia-body">
                            <div class="comida-item">
                                <span class="badge desayuno">Desayuno</span>
                                <p><?php echo htmlspecialchars($dia['desayuno']); ?></p>
                            </div>
                            <div class="comida-item">
                                <span class="badge almuerzo">Almuerzo</span>
                                <p><?php echo htmlspecialchars($dia['almuerzo']); ?></p>
                            </div>
                            <div class="comida-item">
                                <span class="badge cena">Cena</span>
                                <p><?php echo htmlspecialchars($dia['cena']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='alerta-error'><p class='no-datos'>No se encontraron menús asignados para este registro en la tabla 'detalles_dieta'.</p></div>";
            }
        } else {
            echo "<div class='alerta-error'><p class='no-datos'>Error: No se proporcionó un ID de registro válido para cargar la dieta.</p></div>";
        }
        ?>
    </div>
</div>

<style>
.recomendaciones-container {
    padding: 20px;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.titulo-seccion {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 5px;
}
.subtitulo-seccion {
    color: #718096;
    margin-bottom: 25px;
    font-size: 1rem;
}
.calendario-semanal {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}
.dia-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    overflow: hidden;
    border: 1px solid #e2e8f0;
    transition: transform 0.2s;
}
.dia-card:hover {
    transform: translateY(-4px);
}
.dia-header {
    background: linear-gradient(135deg, #48bb78, #38a169); /* Verde Saludable */
    color: white;
    padding: 12px;
    text-align: center;
    font-weight: bold;
}
.dia-header h4 { margin: 0; font-size: 1.2rem; }
.dia-body { padding: 15px; }
.comida-item {
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #edf2f7;
}
.comida-item:last-child {
    margin-bottom: 0;
    border-bottom: none;
    padding-bottom: 0;
}
.badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: bold;
    margin-bottom: 5px;
}
.desayuno { background: #feebc8; color: #c05621; }
.almuerzo { background: #c6f6d5; color: #22543d; }
.cena { background: #e2e8f0; color: #4a5568; }
.comida-item p { margin: 0; color: #4a5568; font-size: 0.95rem; line-height: 1.4; }
.alerta-error {
    grid-column: 1 / -1;
    background-color: #fff5f5;
    border: 1px solid #fed7d7;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
}
.no-datos { color: #c53030; font-weight: bold; margin: 0; }
</style>