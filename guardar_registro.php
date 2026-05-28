<?php
/**
 * Sistema de Historial Nutricional - Registro de Dieta Semanal
 * Profesor: Alfredo Romero García
 * Alumno: Jonathan Alberto González Reyes
 */

// 1. Incluir tu conexión existente a la base de datos
// Cambia 'conexion.php' por el nombre real de tu archivo de conexión si es diferente
include_once('conexion.php');

/**
 * Función para registrar el menú semanal automatizado
 * * @param mysqli $conexion   La variable de tu conexión MySQL
 * @param int    $id_registro El ID del reporte/historial que se acaba de guardar
 * @param string $tipo_dieta  El resultado del triaje ('baja_carbohidratos', 'baja_grasas', 'equilibrada')
 */
function registrarDietaSemanal($conexion, $id_registro, $tipo_dieta) {
    
    // Validar y limpiar el string del tipo de dieta
    $tipo_dieta = strtolower(str_replace(' ', '_', trim($tipo_dieta)));

    // 2. Diccionario con los menús estructurados por día de la semana
    $menues_disponibles = [
        'baja_carbohidratos' => [
            'Lunes' => ['D' => 'Huevos con espinacas y aguacate', 'A' => 'Pechuga a la plancha con ensalada verde', 'C' => 'Salmón o filete de pescado con brócoli al vapor'],
            'Martes' => ['D' => 'Omelette de champiñones y queso', 'A' => 'Ensalada de atún en agua con aderezo de oliva', 'C' => 'Tacos de lechuga con carne molida de res'],
            'Miércoles' => ['D' => 'Licuado de proteína con fresas y almendras', 'A' => 'Pollo al curry con verduras (sin arroz)', 'C' => 'Calabacitas rellenas de queso y pollo'],
            'Jueves' => ['D' => 'Huevos estrellados con tocino de pavo y nopal', 'A' => 'Bife de carne con espárragos grillados', 'C' => 'Sopa de verduras con pollo deshebrado'],
            'Viernes' => ['D' => 'Aguacate relleno de huevo al horno', 'A' => 'Cerdo en salsa verde con nopales', 'C' => 'Ensalada César con pollo (sin crotones)'],
            'Sábado' => ['D' => 'Plato de requesón con nueces y semillas', 'A' => 'Pescado empapelado con verduras mixtas', 'C' => 'Brochetas de pollo y pimiento morrón'],
            'Domingo' => ['D' => 'Chilaquiles ligeros en cama de nopal con pollo', 'A' => 'Carne asada con cebollitas y guacamole', 'C' => 'Consomé de pollo claro con verduras']
        ],
        'baja_grasas' => [
            'Lunes' => ['D' => 'Avena con leche descremada y manzana', 'A' => 'Pechuga de pollo hervida con arroz integral', 'C' => 'Sándwich de pan integral con pechuga de pavo'],
            'Martes' => ['D' => 'Claras de huevo con tomate y cebolla', 'A' => 'Filete de pescado blanco al vapor con quinoa', 'C' => 'Tostadas de deshebrada de pollo (sin grasa)'],
            'Miércoles' => ['D' => 'Yogur griego 0% grasa con papaya', 'A' => 'Lentejas guisadas con plátano macho y verduras', 'C' => 'Ensalada de espinacas con queso panela'],
            'Jueves' => ['D' => 'Licuado de plátano con avena y agua', 'A' => 'Tacos de guisado de champiñones y verduras', 'C' => 'Sopa de pasta integral con verduras'],
            'Viernes' => ['D' => 'Pan tostado integral con requesón y miel', 'A' => 'Caldo de res desgrasado con bastantes verduras', 'C' => 'Pescado a la plancha con puré de papa (sin mantequilla)'],
            'Sábado' => ['D' => 'Fruta picada (melón, sandía) con queso cottage', 'A' => 'Pollo a la mexicana con frijoles de la olla', 'C' => 'Pita integral rellena de vegetales al vapor'],
            'Domingo' => ['D' => 'Enchiladas verdes de pollo (sin freír la tortilla)', 'A' => 'Filete de res magro con ensalada de la casa', 'C' => 'Sopa de hongos con epazote']
        ],
        'equilibrada' => [
            'Lunes' => ['D' => 'Huevo con jamón de pavo y 1 tortilla', 'A' => 'Milanesa a la plancha, arroz y ensalada', 'C' => 'Sincronizada de queso panela con aguacate'],
            'Martes' => ['D' => 'Licuado de avena, fresa y leche semidesnatada', 'A' => 'Guisado de puerco con nopales y frijoles', 'C' => 'Ensalada de atún con galletas habaneras'],
            'Miércoles' => ['D' => 'Molletes con queso y pico de gallo', 'A' => 'Caldo de pollo con arroz y verduras', 'C' => 'Cereal integral con leche y plátano'],
            'Jueves' => ['D' => 'Huevos a la mexicana con frijoles refritos ligeros', 'A' => 'Tacos de cecina con nopales asados', 'C' => 'Pan con crema de cacahuate y rodajas de plátano'],
            'Viernes' => ['D' => 'Yogur con granola y manzana verde', 'A' => 'Pescado frito ligero o al mojo de ajo con arroz', 'C' => 'Quesadillas de flor de calabaza o champiñones'],
            'Sábado' => ['D' => 'Hot cakes de avena con miel de abeja', 'A' => 'Pozole de pollo (moderado en maíz) con lechuga', 'C' => 'Sándwich club ligero'],
            'Domingo' => ['D' => 'Barbacoa de pollo o res magra con consomé', 'A' => 'Ensalada rusa con pollo y galletas saladas', 'C' => 'Tacos de requesón preparados']
        ]
    ];

    // 3. Control de seguridad por si el diagnóstico no coincide con las opciones
    $dieta_final = array_key_exists($tipo_dieta, $menues_disponibles) ? $tipo_dieta : 'equilibrada';
    $menu_elegido = $menues_disponibles[$dieta_final];

    // 4. Preparar la consulta preparada (Prepared Statement) para MySQL
    $query_detalle = "INSERT INTO detalles_dieta (id_registro, dia, desayuno, almuerzo, cena) VALUES (?, ?, ?, ?, ?)";
    $stmt_detalle = $conexion->prepare($query_detalle);

    if ($stmt_detalle) {
        // Recorrer los 7 días y ejecutarlos en ráfaga
        foreach ($menu_elegido as $dia_semana => $comidas) {
            $desayuno_txt = $comidas['D'];
            $almuerzo_txt = $comidas['A'];
            $cena_txt = $comidas['C'];
            
            $stmt_detalle->bind_param("issss", $id_registro, $dia_semana, $desayuno_txt, $almuerzo_txt, $cena_txt);
            $stmt_detalle->execute();
        }
        $stmt_detalle->close();
        return true;
    } else {
        return false;
    }
}
?>