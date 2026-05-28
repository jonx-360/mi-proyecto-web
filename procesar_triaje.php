<?php
session_start();
require_once 'conexion.php';

// Verificar que el usuario tenga una sesión activa
if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.html');
    exit;
}

$usuario_id = $_POST['usuario_id'];

// 1. CAPTURA DE RESPUESTAS LARGAS Y DEFINIDAS DEL CUESTIONARIO
$g1 = $_POST['grasas_fritos'] ?? '';
$g2 = $_POST['grasas_adiciones'] ?? '';
$g3 = $_POST['grasas_botanas'] ?? '';
$g4 = $_POST['grasas_piel'] ?? '';

$c1 = $_POST['carbos_bebidas'] ?? '';
$c2 = $_POST['carbos_refinados'] ?? '';
$c3 = $_POST['carbos_antojos'] ?? '';
$c4 = $_POST['carbos_azucar'] ?? '';

$o1 = $_POST['org_omitir'] ?? '';
$o2 = $_POST['org_calle'] ?? '';
$o3 = $_POST['org_verduras'] ?? '';
$o4 = $_POST['org_pantalla'] ?? '';

// 2. GUARDAR EN LA BASE DE DATOS DE XAMPP (TABLA PRINCIPAL)
try {
    $sql = "INSERT INTO respuestas_triaje 
            (usuario_id, grasas_fritos, grasas_adiciones, grasas_botanas, grasas_piel, 
             carbos_bebidas, carbos_refinados, carbos_antojos, carbos_azucar, 
             org_omitir, org_calle, org_verduras, org_pantalla) 
            VALUES 
            (:u, :g1, :g2, :g3, :g4, :c1, :c2, :c3, :c4, :o1, :o2, :o3, :o4)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':u' => $usuario_id, ':g1' => $g1, ':g2' => $g2, ':g3' => $g3, ':g4' => $g4,
        ':c1' => $c1, ':c2' => $c2, ':c3' => $c3, ':c4' => $c4,
        ':o1' => $o1, ':o2' => $o2, ':o3' => $o3, ':o4' => $o4
    ]);
    
    // Recuperamos el ID recién creado de esta inserción
    $id_registro = $pdo->lastInsertId();

} catch (\PDOException $e) {
    die("Error al registrar respuestas: " . $e->getMessage());
}

// 3. EVALUACIÓN DE PUNTUACIONES BASADA EN RESPUESTAS DESCRIPTIVAS
function evaluarRiesgoLargo($r1, $r2, $r3, $r4) {
    $total = 0;
    $respuestas = [$r1, $r2, $r3, $r4];
    
    foreach ($respuestas as $r) {
        if (strpos($r, 'Priorizo') !== false || strpos($r, 'Evito') !== false || strpos($r, 'Consumo diariamente verduras') !== false || strpos($r, 'Me concentro exclusivamente') !== false) {
            $total += 0; 
        } elseif (strpos($r, 'Ocasionalmente') !== false || strpos($r, 'Modero') !== false || strpos($r, 'A veces consumo vegetales') !== false || strpos($r, 'Reviso notificaciones') !== false) {
            $total += 1; 
        } elseif (strpos($r, 'Frecuentemente') !== false || strpos($r, 'Suelo añadir') !== false || strpos($r, 'Rara vez incluyo vegetales') !== false || strpos($r, 'Sento ver series') !== false) {
            $total += 2; 
        } elseif (strpos($r, 'Forma diaria') !== false || strpos($r, 'Indispensable añadir') !== false || strpos($r, 'diario papas') !== false || strpos($r, 'Incapaz de retirar') !== false || strpos($r, 'No tengo un horario') !== false || strpos($r, 'Casi todas mis comidas principales son adquiridas en puestos') !== false || strpos($r, 'Excluyo por completo') !== false || strpos($r, 'Mantengo una pantalla encendida') !== false) {
            $total += 3; 
        }
    }
    return $total;
}

$puntosGrasas = evaluarRiesgoLargo($g1, $g2, $g3, $g4);
$puntosCarbos = evaluarRiesgoLargo($c1, $c2, $c3, $c4);
$puntosOrg    = evaluarRiesgoLargo($o1, $o2, $o3, $o4);

// 4. ALGORITMO DE DETECCIÓN DE PROBLEMAS CRÍTICOS
$problemas = [];
if ($puntosGrasas >= 6) {
    $problemas[] = "⚠️ <strong>Riesgo Cardiovascular Elevado:</strong> Tu consumo recurrente de grasas saturadas, mantecas y fritos eleva el colesterol LDL. <a href='https://www.myfitnesspal.com' target='_blank' class='link-info'>Aprende a rastrear grasas trans aquí</a>.";
}
if ($puntosCarbos >= 6) {
    $problemas[] = "⚠️ <strong>Alerta de Carga Glucémica Alta:</strong> La ingesta sistemática de azúcares libres y harinas refinadas provoca picos drásticos de insulina. <a href='https://www.sinazucar.org' target='_blank' class='link-info'>Mira el azúcar real de tus alimentos cotidianos</a>.";
}
if ($puntosOrg >= 6) {
    $problemas[] = "⚠️ <strong>Metabolismo Desorganizado:</strong> La ausencia de horarios fijos para comer, la omisión de comidas y cenar viendo pantallas altera tus ritmos circadianos digestivos. <a href='https://fitia.app' target='_blank' class='link-info'>Ver consejos de porciones prácticas</a>.";
}
if (empty($problemas)) {
    $problemas[] = "✅ <strong>¡Hábitos Saludables Detectados!</strong> Tu balance y selección de macronutrientes se encuentra dentro de un rango clínico óptimo. Sigue informándote en <a href='https://www.sinazucar.org' target='_blank' class='link-info'>SinAzúcar.org</a>.";
}

// 5. BANCO DE DATOS INTEGRADO CON MACRONUTRIENTES POR DÍA
$bancoCarbos = [
    'Lunes' => [
        'D' => ["Plato" => "Huevos con espinacas y aguacate", "Cal" => 310, "Carbos" => "4g", "Grasas" => "22g"],
        'A' => ["Plato" => "Pechuga a la plancha con ensalada verde", "Cal" => 420, "Carbos" => "12g", "Grasas" => "8g"],
        'C' => ["Plato" => "Salmón o filete de pescado con brócoli al vapor", "Cal" => 380, "Carbos" => "8g", "Grasas" => "14g"]
    ],
    'Martes' => [
        'D' => ["Plato" => "Omelette de champiñones y queso", "Cal" => 290, "Carbos" => "5g", "Grasas" => "18g"],
        'A' => ["Plato" => "Ensalada de atún en agua con aderezo de oliva", "Cal" => 340, "Carbos" => "10g", "Grasas" => "12g"],
        'C' => ["Plato" => "Tacos de lechuga con carne molida de res", "Cal" => 310, "Carbos" => "9g", "Grasas" => "15g"]
    ],
    'Miércoles' => [
        'D' => ["Plato" => "Licuado de proteína con fresas y almendras", "Cal" => 280, "Carbos" => "15g", "Grasas" => "10g"],
        'A' => ["Plato" => "Pollo al curry con verduras (sin arroz)", "Cal" => 410, "Carbos" => "14g", "Grasas" => "11g"],
        'C' => ["Plato" => "Calabacitas rellenas de queso y pollo", "Cal" => 270, "Carbos" => "11g", "Grasas" => "9g"]
    ],
    'Jueves' => [
        'D' => ["Plato" => "Huevos estrellados con tocino de pavo y nopal", "Cal" => 320, "Carbos" => "6g", "Grasas" => "20g"],
        'A' => ["Plato" => "Bife de carne con espárragos grillados", "Cal" => 490, "Carbos" => "8g", "Grasas" => "24g"],
        'C' => ["Plato" => "Sopa de verduras con pollo deshebrado", "Cal" => 230, "Carbos" => "12g", "Grasas" => "5g"]
    ],
    'Viernes' => [
        'D' => ["Plato" => "Aguacate relleno de huevo al horno", "Cal" => 340, "Carbos" => "5g", "Grasas" => "26g"],
        'A' => ["Plato" => "Cerdo en salsa verde con nopales", "Cal" => 450, "Carbos" => "13g", "Grasas" => "19g"],
        'C' => ["Plato" => "Ensalada César con pollo (sin crotones)", "Cal" => 360, "Carbos" => "10g", "Grasas" => "16g"]
    ],
    'Sábado' => [
        'D' => ["Plato" => "Plato de requesón con nueces y semillas", "Cal" => 260, "Carbos" => "8g", "Grasas" => "15g"],
        'A' => ["Plato" => "Pescado empapelado con verduras mixtas", "Cal" => 320, "Carbos" => "11g", "Grasas" => "7g"],
        'C' => ["Plato" => "Brochetas de pollo y pimiento morrón", "Cal" => 290, "Carbos" => "9g", "Grasas" => "8g"]
    ],
    'Domingo' => [
        'D' => ["Plato" => "Chilaquiles ligeros en cama de nopal con pollo", "Cal" => 350, "Carbos" => "24g", "Grasas" => "11g"],
        'A' => ["Plato" => "Carne asada con cebollitas y guacamole", "Cal" => 520, "Carbos" => "12g", "Grasas" => "28g"],
        'C' => ["Plato" => "Consomé de pollo claro con verduras", "Cal" => 210, "Carbos" => "10g", "Grasas" => "4g"]
    ]
];

$bancoGrasas = [
    'Lunes' => [
        'D' => ["Plato" => "Avena con leche descremada y manzana", "Cal" => 340, "Carbos" => "48g", "Grasas" => "4g"],
        'A' => ["Plato" => "Pechuga de pollo hervida con arroz integral", "Cal" => 460, "Carbos" => "45g", "Grasas" => "5g"],
        'C' => ["Plato" => "Sándwich de pan integral con pechuga de pavo", "Cal" => 280, "Carbos" => "36g", "Grasas" => "3g"]
    ],
    'Martes' => [
        'D' => ["Plato" => "Claras de huevo con tomate y cebolla", "Cal" => 190, "Carbos" => "8g", "Grasas" => "1g"],
        'A' => ["Plato" => "Filete de pescado blanco al vapor con quinoa", "Cal" => 390, "Carbos" => "38g", "Grasas" => "4g"],
        'C' => ["Plato" => "Tostadas de deshebrada de pollo (sin grasa)", "Cal" => 310, "Carbos" => "32g", "Grasas" => "3g"]
    ],
    'Miércoles' => [
        'D' => ["Plato" => "Yogur griego 0% grasa con papaya", "Cal" => 220, "Carbos" => "26g", "Grasas" => "0g"],
        'A' => ["Plato" => "Lentejas guisadas con plátano macho y verduras", "Cal" => 430, "Carbos" => "58g", "Grasas" => "5g"],
        'C' => ["Plato" => "Ensalada de espinacas con queso panela", "Cal" => 240, "Carbos" => "14g", "Grasas" => "6g"]
    ],
    'Jueves' => [
        'D' => ["Plato" => "Licuado de plátano con avena y agua", "Cal" => 260, "Carbos" => "46g", "Grasas" => "2g"],
        'A' => ["Plato" => "Tacos de guisado de champiñones y verduras", "Cal" => 290, "Carbos" => "34g", "Grasas" => "4g"],
        'C' => ["Plato" => "Sopa de pasta integral con verduras", "Cal" => 250, "Carbos" => "41g", "Grasas" => "3g"]
    ],
    'Viernes' => [
        'D' => ["Plato" => "Pan tostado integral con requesón y miel", "Cal" => 270, "Carbos" => "39g", "Grasas" => "4g"],
        'A' => ["Plato" => "Caldo de res desgrasado con bastantes verduras", "Cal" => 360, "Carbos" => "28g", "Grasas" => "6g"],
        'C' => ["Plato" => "Pescado a la plancha con puré de papa (sin mantequilla)", "Cal" => 380, "Carbos" => "35g", "Grasas" => "5g"]
    ],
    'Sábado' => [
        'D' => ["Plato" => "Fruta picada (melón, sandía) con queso cottage", "Cal" => 210, "Carbos" => "31g", "Grasas" => "2g"],
        'A' => ["Plato" => "Pollo a la mexicana con frijoles de la olla", "Cal" => 410, "Carbos" => "36g", "Grasas" => "7g"],
        'C' => ["Plato" => "Pita integral rellena de vegetales al vapor", "Cal" => 230, "Carbos" => "33g", "Grasas" => "2g"]
    ],
    'Domingo' => [
        'D' => ["Plato" => "Enchiladas verdes de pollo (sin freír la tortilla)", "Cal" => 380, "Carbos" => "42g", "Grasas" => "8g"],
        'A' => ["Plato" => "Filete de res magro con ensalada de la casa", "Cal" => 440, "Carbos" => "18g", "Grasas" => "9g"],
        'C' => ["Plato" => "Sopa de hongos con epazote", "Cal" => 160, "Carbos" => "22g", "Grasas" => "2g"]
    ]
];

// Selección del tipo de menú según el resultado de riesgos
if ($puntosCarbos >= $puntosGrasas) {
    $tipoMenu = "Menú de Variación Glucémica Inteligente (Bajo en Carbohidratos)";
    $menuSemanal = $bancoCarbos;
} else {
    $tipoMenu = "Menú de Variación Cardioprotectora Ligera (Bajo en Grasas)";
    $menuSemanal = $bancoGrasas;
}

// 6. GUARDAR RECOMENDACIONES DIARIAS EN LA TABLA DETALLES_DIETA (SOLO TEXTO DEL PLATO)
try {
    $sql_detalle = "INSERT INTO detalles_dieta (id_registro, dia, desayuno, almuerzo, cena) VALUES (?, ?, ?, ?, ?)";
    $stmt_d = $pdo->prepare($sql_detalle);
    
    foreach ($menuSemanal as $dia_nombre => $comidas) {
        $stmt_d->execute([
            $id_registro, 
            $dia_nombre, 
            $comidas['D']['Plato'], 
            $comidas['A']['Plato'], 
            $comidas['C']['Plato']
        ]);
    }
} catch (\PDOException $e) {
    die("Error al guardar el desglose semanal: " . $e->getMessage());
}

// 7. GUARDAR REGISTRO GENERAL EN EL HISTORIAL
try {
    $sql_historial = "INSERT INTO historial_diagnosticos 
    (usuario_id, puntos_grasas, puntos_carbos, puntos_organizacion, tipo_menu, desayuno_plato, comida_plato, cena_plato) 
    VALUES (:u, :pg, :pc, :po, :tm, :des, :com, :cen)";
    
    $stmt_h = $pdo->prepare($sql_historial);
    $stmt_h->execute([
        ':u'  => $usuario_id,
        ':pg' => $puntosGrasas,
        ':pc' => $puntosCarbos,
        ':po' => $puntosOrg,
        ':tm' => $tipoMenu,
        ':des'=> $menuSemanal["Lunes"]["D"]["Plato"], 
        ':com'=> $menuSemanal["Lunes"]["A"]["Plato"],
        ':cen'=> $menuSemanal["Lunes"]["C"]["Plato"]
    ]);
} catch (\PDOException $e) {
    die("Error al guardar en el historial: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de Diagnóstico Dinámico Pro</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .card-resultado {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
            border-left: 6px solid #ff7675;
            text-align: left;
        }
        
        .calendario-semanal {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .dia-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s;
            text-align: left;
            display: flex;
            flex-direction: column;
        }
        .dia-card:hover {
            transform: translateY(-4px);
        }
        .dia-header {
            background: linear-gradient(135deg, #1b4d3e, #2cc175);
            color: white;
            padding: 12px;
            text-align: center;
            font-weight: bold;
        }
        .dia-header h4 { margin: 0; font-size: 1.2rem; }
        .dia-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        
        .comida-item {
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf2f7;
        }
        .comida-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
            padding-bottom: 0;
        }

        .momento-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .badge-momento {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .desayuno-b { background: #feebc8; color: #c05621; }
        .almuerzo-b { background: #c6f6d5; color: #22543d; }
        .cena-b { background: #e2e8f0; color: #4a5568; }
        
        .comida-item p { margin: 0 0 8px 0; color: #2d3748; font-size: 0.95rem; line-height: 1.4; font-weight: 500; }
        
        /* Contenedor de etiquetas técnicas cal, carbos, grasa */
        .macros-container {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }
        .macro-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10.5px;
            font-weight: bold;
        }
        .cal { background: #ffeaa7; color: #b7791f; }
        .carbo { background: #74b9ff; color: #2b6cb0; }
        .grasa { background: #fab1a0; color: #c53030; }
        
        .link-info {
            color: #2cc175;
            font-weight: bold;
            text-decoration: none;
            border-bottom: 1px dashed #2cc175;
        }
        .link-info:hover {
            color: #1b4d3e;
            border-bottom-style: solid;
        }

        @media print {
            @page { size: A4; margin: 20mm 15mm; }
            body { background: #ffffff !important; color: #2c3e50 !important; font-size: 11pt; }
            body::before, body::after, .btn-submit, a { display: none !important; }
            .container { background: none !important; border: none !important; box-shadow: none !important; padding: 0 !important; max-width: 100% !important; backdrop-filter: none !important; }
            h2 { color: #1b4d3e !important; text-align: left !important; border-bottom: 2px solid #2cc175; padding-bottom: 8px; }
            .calendario-semanal { grid-template-columns: 1fr 1fr !important; gap: 15px !important; }
            .dia-card { page-break-inside: avoid; border: 1px solid #cbd5e1 !important; box-shadow: none !important; }
            .dia-header { background: #1b4d3e !important; color: white !important; }
            .macro-badge { border: 1px solid #7f8c8d !important; background: transparent !important; color: #000000 !important; }
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 1100px; margin: 0 auto; padding: 20px;">
    <h2>Panel de Diagnóstico Dinámico 📊</h2>
    <p class="descripcion">Análisis algorítmico avanzado ejecutado con base en respuestas descriptivas de comportamiento.</p>

    <div class="section-title" style="font-size: 1.4rem; font-weight: bold; color: #1b4d3e; margin-top: 20px; text-align: left;">Análisis de Riesgos Corporales</div>
    <div class="card-resultado" style="border-left-color: #2cc175;">
        <?php foreach ($problemas as $prob): ?>
            <p style="margin-bottom: 12px; font-size: 14.5px; line-height: 1.5;"><?php echo $prob; ?></p>
        <?php endforeach; ?>
    </div>

    <div class="section-title" style="font-size: 1.4rem; font-weight: bold; color: #1b4d3e; margin-top: 30px; text-align: left;">Plan Nutricional Semanal: <?php echo $tipoMenu; ?></div>
    <p style="font-size:14px; margin-top:10px; color:#57606f; text-align: left;">Cronograma completo de alimentación balanceada con desglose calórico y de macronutrientes para cada día:</p>
    
    <div class="calendario-semanal">
        <?php foreach ($menuSemanal as $dia => $momentos): ?>
            <div class="dia-card">
                <div class="dia-header">
                    <h4><?php echo $dia; ?></h4>
                </div>
                <div class="dia-body">
                    <div class="comida-item">
                        <div class="momento-line">
                            <span class="badge-momento desayuno-b">Desayuno</span>
                        </div>
                        <p><?php echo $momentos['D']['Plato']; ?></p>
                        <div class="macros-container">
                            <span class="macro-badge cal">🔥 <?php echo $momentos['D']['Cal']; ?> kcal</span>
                            <span class="macro-badge carbo">🍞 C: <?php echo $momentos['D']['Carbos']; ?></span>
                            <span class="macro-badge grasa">🥑 G: <?php echo $momentos['D']['Grasas']; ?></span>
                        </div>
                    </div>

                    <div class="comida-item">
                        <div class="momento-line">
                            <span class="badge-momento almuerzo-b">Almuerzo</span>
                        </div>
                        <p><?php echo $momentos['A']['Plato']; ?></p>
                        <div class="macros-container">
                            <span class="macro-badge cal">🔥 <?php echo $momentos['A']['Cal']; ?> kcal</span>
                            <span class="macro-badge carbo">🍞 C: <?php echo $momentos['A']['Carbos']; ?></span>
                            <span class="macro-badge grasa">🥑 G: <?php echo $momentos['A']['Grasas']; ?></span>
                        </div>
                    </div>

                    <div class="comida-item">
                        <div class="momento-line">
                            <span class="badge-momento cena-b">Cena</span>
                        </div>
                        <p><?php echo $momentos['C']['Plato']; ?></p>
                        <div class="macros-container">
                            <span class="macro-badge cal">🔥 <?php echo $momentos['C']['Cal']; ?> kcal</span>
                            <span class="macro-badge carbo">🍞 C: <?php echo $momentos['C']['Carbos']; ?></span>
                            <span class="macro-badge grasa">🥑 G: <?php echo $momentos['C']['Grasas']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button onclick="window.print()" class="btn-submit" style="background: #1b4d3e; display:block; width:100%; padding:15px; border-radius:12px; color:white; border:none; font-size:16px; font-weight:bold; cursor:pointer; margin-top:30px;">Descargar mi Reporte en PDF 📥</button>
    <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#2cc175; font-weight:bold; text-decoration:none;">Volver a evaluar (Reiniciar Cuestionario)</a>
</div>

</body>
</html>