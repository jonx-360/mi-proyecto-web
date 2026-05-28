<?php
session_start();
require_once 'conexion.php';

// Verificar sesión activa
if (!isset($_SESSION['usuario_id'])) {
    header('Location: registro.html');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$nombre_usuario = $_SESSION['usuario_nombre'];

// Consultar todos los diagnósticos anteriores de este usuario en MySQL
try {
    $stmt = $pdo->prepare("SELECT * FROM historial_diagnosticos WHERE usuario_id = :u ORDER BY fecha_registro DESC");
    $stmt->execute([':u' => $usuario_id]);
    $diagnosticos = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al consultar el historial: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Historial Nutricional - Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        :root {
            --bg-main: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #ecfdf5;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
        }

        .container-pro {
            max-width: 760px;
            margin: 0 auto;
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .header-section h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
        }

        .header-section .descripcion {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 500px;
            margin: 0 auto;
        }

        /* Tarjetas estilo Premium */
        .tarjeta-historial-pro {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .tarjeta-historial-pro:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed var(--border-color);
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .fecha-pro {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .estrategia-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
        }

        /* Contenedor de Scores (Badges interactivos) */
        .score-container-pro {
            display: flex;
            gap: 12px;
            margin: 18px 0;
            flex-wrap: wrap;
        }

        .badge-score-pro {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        /* Resumen del menú estilo bloques limpios */
        .resumen-menu-pro {
            background: #f8fafc;
            border-radius: 14px;
            padding: 16px;
            margin-top: 18px;
            border: 1px solid #f1f5f9;
            display: grid;
            gap: 10px;
        }

        .menu-item {
            font-size: 0.9rem;
            line-height: 1.5;
            color: #334155;
        }

        .menu-item strong {
            color: #1e293b;
            font-weight: 600;
            display: inline-block;
            width: 90px;
        }

        /* Estado Vacío */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: #ffffff;
            border-radius: 20px;
            border: 2px dashed #cbd5e1;
            color: var(--text-muted);
        }

        /* Botones Pro */
        .action-actions {
            margin-top: 32px;
            display: flex;
            gap: 16px;
        }

        .btn-pro {
            flex: 1;
            padding: 14px 24px;
            border-radius: 14px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-pro {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
        }

        .btn-primary-pro:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary-pro {
            background: #ffffff;
            color: #334155;
            border: 1px solid var(--border-color);
        }

        .btn-secondary-pro:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        /* Optimización de impresión limpia */
        @media print {
            body { background: white; padding: 0; }
            .action-actions { display: none; }
            .tarjeta-historial-pro { page-break-inside: avoid; box-shadow: none; border: 1px solid #cbd5e1; }
        }
    </style>
</head>
<body>

<div class="container-pro">
    
    <div class="header-section">
        <h2>Tu Evolución Alimentaria 📈</h2>
        <p class="descripcion">Repasa tus diagnósticos previos, analiza las métricas de riesgo y mantén el control de tus objetivos.</p>
    </div>

    <?php if (empty($diagnosticos)): ?>
        <div class="empty-state">
            <span style="font-size: 40px; display: block; margin-bottom: 10px;">🍃</span>
            <p style="margin: 0; font-weight: 500;">Aún no tienes cuestionarios guardados en tu historial.</p>
            <p style="font-size: 0.85rem; margin-top: 5px;">¡Realiza tu primera evaluación para activar el tablero!</p>
        </div>
    <?php else: ?>
        <?php foreach ($diagnosticos as $diag): 
            // Formatear la fecha para que sea legible
            $fecha = date("d/m/Y - H:i", strtotime($diag['fecha_registro']));
            
            // Lógica Pro: Semáforos más sutiles y profesionales (Verde suave vs Rojo suave)
            $g_bg = $diag['puntos_grasas'] >= 6 ? 'var(--danger-light)' : 'var(--primary-light)';
            $g_txt = $diag['puntos_grasas'] >= 6 ? 'var(--danger)' : 'var(--primary-dark)';
            
            $c_bg = $diag['puntos_carbos'] >= 6 ? 'var(--danger-light)' : 'var(--primary-light)';
            $c_txt = $diag['puntos_carbos'] >= 6 ? 'var(--danger)' : 'var(--primary-dark)';
            
            $o_bg = $diag['puntos_organizacion'] >= 6 ? 'var(--danger-light)' : 'var(--primary-light)';
            $o_txt = $diag['puntos_organizacion'] >= 6 ? 'var(--danger)' : 'var(--primary-dark)';
        ?>
            <div class="tarjeta-historial-pro">
                <div class="card-top">
                    <div class="fecha-pro">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
                        <?php echo $fecha; ?>
                    </div>
                    <div class="estrategia-badge">
                        🎯 <?php echo htmlspecialchars($diag['tipo_menu']); ?>
                    </div>
                </div>
                
                <div class="score-container-pro">
                    <span class="badge-score-pro" style="background: <?php echo $g_bg; ?>; color: <?php echo $g_txt; ?>;">
                        🥑 Grasas: <strong><?php echo $diag['puntos_grasas']; ?> pts</strong>
                    </span>
                    <span class="badge-score-pro" style="background: <?php echo $c_bg; ?>; color: <?php echo $c_txt; ?>;">
                        🍞 Carbohidratos: <strong><?php echo $diag['puntos_carbos']; ?> pts</strong>
                    </span>
                    <span class="badge-score-pro" style="background: <?php echo $o_bg; ?>; color: <?php echo $o_txt; ?>;">
                        ⏱️ Hábitos: <strong><?php echo $diag['puntos_organizacion']; ?> pts</strong>
                    </span>
                </div>

                <div class="resumen-menu-pro">
                    <div class="menu-item"><strong>🍳 Desayuno:</strong> <?php echo htmlspecialchars($diag['desayuno_plato']); ?></div>
                    <div class="menu-item"><strong>🥩 Comida:</strong> <?php echo htmlspecialchars($diag['comida_plato']); ?></div>
                    <div class="menu-item"><strong>🥗 Cena:</strong> <?php echo htmlspecialchars($diag['cena_plato']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="action-actions">
        <a href="index.php" class="btn-pro btn-primary-pro">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Nueva Evaluación
        </a>
        <a href="index.php" onclick="window.print(); return false;" class="btn-pro btn-secondary-pro">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Imprimir Historial
        </a>
    </div>
</div>

</body>
</html>