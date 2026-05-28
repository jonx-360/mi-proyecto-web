<div class="recomendaciones-container">
    <h2 class="titulo-seccion">Tu Plan Alimentario de la Semana</h2>
    <p class="subtitulo-seccion">Basado en tus resultados, este es el menú recomendado para cada día:</p>

    <div class="calendario-semanal">
        <?php
        // Nota: Asegúrate de tener la variable $id_registro del reporte actual disponible
        $sql_semana = "SELECT * FROM detalles_dieta WHERE id_registro = " . intval($id_registro);
        $res_semana = $conexion->query($sql_semana);

        if ($res_semana && $res_semana->num_rows > 0) {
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
            echo "<p class='no-datos'>Aún no hay recomendaciones asignadas para este registro.</p>";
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
    background: linear-gradient(135deg, #48bb78, #38a169); /* Color verde saludable */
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
.no-datos { color: #e53e3e; font-weight: bold; }
</style>