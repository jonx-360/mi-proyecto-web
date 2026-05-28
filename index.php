<?php
// Iniciamos sesión para verificar que el usuario realmente pasó por la pantalla de registro
session_start();

// Si no existe un usuario registrado en la sesión, lo mandamos de regreso a registrarse
if (!isset($_SESSION['usuario_id'])) {
    header('Location: registro.html');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$nombre_usuario = $_SESSION['usuario_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluación Diagnóstica - Sistema Nutricional</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        /* Estilos específicos "Pro" para la barra de progreso y navegación del cuestionario */
        .progress-container {
            width: 100%;
            background: rgba(0, 0, 0, 0.05);
            height: 8px;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
        }
        .progress-bar {
            width: 33.33%; /* Inicia en la primera sección */
            height: 100%;
            background: linear-gradient(90deg, #2cc175, #1b4d3e);
            border-radius: 10px;
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .badge-seccion {
            display: inline-block;
            background: #1b4d3e;
            color: white;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: bold;
            border-radius: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 25px;
            color: #1b4d3e;
        }
        
        /* NUEVOS ESTILOS: Cuadros para las preguntas (Cards) */
        .question-block {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .question-block:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }
        .question-text {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 18px;
            line-height: 1.4;
        }
        .option-label {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 14px 16px;
            margin-bottom: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
            color: #4a5568;
        }
        .option-label:last-child {
            margin-bottom: 0;
        }
        .option-label:hover {
            background: #edf2f7;
            border-color: #cbd5e1;
        }
        .option-label input[type="radio"] {
            margin-right: 12px;
            accent-color: #2cc175; /* Color moderno para el radio button */
            transform: scale(1.1);
        }

        /* Ocultar las secciones secundarias inicialmente para simular pasos dinámicos por JS */
        .form-step {
            display: none;
            animation: fadeInStep 0.4s ease-out forwards;
        }
        .form-step.active {
            display: block;
        }
        @keyframes fadeInStep {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-navigation-container {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 30px;
        }
        .btn-nav {
            background: #7f8c8d;
            color: white;
            border: none;
            padding: 14px 20px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-nav:hover {
            background: #57606f;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <div class="container" style="max-width: 650px; margin: 0 auto; padding: 20px;">
        <div class="progress-container">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <h2>Hola, <?php echo htmlspecialchars($nombre_usuario); ?> 👋</h2>
        <p class="descripcion">Completa tu triaje inicial para analizar tus hábitos culinarios y de carbohidratos.</p>

        <form action="procesar_triaje.php" method="POST">
            
            <input type="hidden" name="usuario_id" value="<?php echo $usuario_id; ?>">

            <!-- PASO 1 -->
            <div class="form-step active" id="paso1">
                <span class="badge-seccion">Paso 1 de 3</span>
                <div class="section-title">Sección 1: Grasas y Métodos de Cocción</div>
                
                <div class="question-block">
                    <div class="question-text">1. ¿Consumes alimentos fritos, capeados o empanizados en tu día a día?</div>
                    <label class="option-label"><input type="radio" name="grasas_fritos" value="Priorizo preparaciones al vapor, al horno o crudas sin aceites añadidos." required> Priorizo preparaciones al vapor, al horno o crudas sin aceites añadidos.</label>
                    <label class="option-label"><input type="radio" name="grasas_fritos" value="Ocasionalmente consumo alimentos fritos (máximo 1 o 2 veces por semana)."> Ocasionalmente consumo alimentos fritos (máximo 1 o 2 veces por semana).</label>
                    <label class="option-label"><input type="radio" name="grasas_fritos" value="Frecuentemente elijo comidas que contienen empanizados o alimentos capeados."> Frecuentemente elijo comidas que contienen empanizados o alimentos capeados.</label>
                    <label class="option-label"><input type="radio" name="grasas_fritos" value="De forma diaria consumo alimentos fritos en aceite reutilizado o manteca vegetal."> De forma diaria consumo alimentos fritos en aceite reutilizado o manteca vegetal.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">2. ¿Sueles añadir mantequilla, margarina o exceso de aceite al cocinar tus comidas?</div>
                    <label class="option-label"><input type="radio" name="grasas_adiciones" value="Evito usar añadidos grasos, cocino con sartenes antiadherentes o agua." required> Evito usar añadidos grasos, cocino con sartenes antiadherentes o agua.</label>
                    <label class="option-label"><input type="radio" name="grasas_adiciones" value="Modero el aceite midiendo las porciones con cuchara para no excederme."> Modero el aceite midiendo las porciones con cuchara para no excederme.</label>
                    <label class="option-label"><input type="radio" name="grasas_adiciones" value="Suelo añadir chorros de aceite o cubos de mantequilla a la mayoría de guisados."> Suelo añadir chorros de aceite o cubos de mantequilla a la mayoría de guisados.</label>
                    <label class="option-label"><input type="radio" name="grasas_adiciones" value="Indispensable añadir manteca o barras de margarina para dar sabor tradicional."> Indispensable añadir manteca o barras de margarina para dar sabor tradicional.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">3. ¿Consumes frecuentemente botanas embolsadas, pan dulce o comida rápida de la calle?</div>
                    <label class="option-label"><input type="radio" name="grasas_botanas" value="Evito las botanas procesadas; prefiero frutos secos o fruta natural." required> Evito las botanas procesadas; prefiero frutos secos o fruta natural.</label>
                    <label class="option-label"><input type="radio" name="grasas_botanas" value="Ocasionalmente consumo alguna botana o pieza de pan dulce el fin de semana."> Ocasionalmente consumo alguna botana o pieza de pan dulce el fin de semana.</label>
                    <label class="option-label"><input type="radio" name="grasas_botanas" value="Frecuentemente compro frituras industriales o pan dulce por las tardes."> Frecuentemente compro frituras industriales o pan dulce por las tardes.</label>
                    <label class="option-label"><input type="radio" name="grasas_botanas" value="Consumo diario papas fritas, hamburguesas, pizzas o garnachas callejeras."> Consumo diario papas fritas, hamburguesas, pizzas o garnachas callejeras.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">4. ¿Evitas retirar la grasa visible de la carne o la piel del pollo antes de comer?</div>
                    <label class="option-label"><input type="radio" name="grasas_piel" value="Evito la grasa visible y retiro minuciosamente toda la piel del pollo." required> Evito la grasa visible y retiro minuciosamente toda la piel del pollo.</label>
                    <label class="option-label"><input type="radio" name="grasas_piel" value="Ocasionalmente consumo cortes con grasa, pero retiro la mayoría en el plato."> Ocasionalmente consumo cortes con grasa, pero retiro la mayoría en el plato.</label>
                    <label class="option-label"><input type="radio" name="grasas_piel" value="Frecuentemente como carne de cerdo con grasa o pollo con su piel dorada."> Frecuentemente como carne de cerdo con grasa o pollo con su piel dorada.</label>
                    <label class="option-label"><input type="radio" name="grasas_piel" value="Incapaz de retirar la piel o grasa por preferencia estricta de textura."> Incapaz de retirar la piel o grasa por preferencia estricta de textura.</label>
                </div>

                <div class="btn-navigation-container">
                    <span></span> <button type="button" class="btn-nav" style="background-color: #2cc175;" onclick="cambiarPaso(2)">Siguiente Sección →</button>
                </div>
            </div>

            <!-- PASO 2 -->
            <div class="form-step" id="paso2">
                <span class="badge-seccion">Paso 2 de 3</span>
                <div class="section-title">Sección 2: Carbohidratos y Azúcares</div>

                <div class="question-block">
                    <div class="question-text">1. ¿Acompañas tus comidas principales con refrescos, jugos embotellados o aguas endulzadas?</div>
                    <label class="option-label"><input type="radio" name="carbos_bebidas" value="Evito azúcares y únicamente consumo agua simple, té o café sin endulzar."> Evito azúcares y únicamente consumo agua simple, té o café sin endulzar.</label>
                    <label class="option-label"><input type="radio" name="carbos_bebidas" value="Modero mi consumo prefiriendo bebidas light o jugos naturales sin azúcar añadida."> Modero mi consumo prefiriendo bebidas light o jugos naturales sin azúcar añadida.</label>
                    <label class="option-label"><input type="radio" name="carbos_bebidas" value="Suelo añadir azúcar de mesa o jarabes a mis bebidas de manera regular."> Suelo añadir azúcar de mesa o jarabes a mis bebidas de manera regular.</label>
                    <label class="option-label"><input type="radio" name="carbos_bebidas" value="Incapaz de retirar el refresco o jugos industrializados de mis comidas diarias."> Incapaz de retirar el refresco o jugos industrializados de mis comidas diarias.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">2. ¿Prefieres el pan blanco, las harinas refinadas y el arroz blanco sobre las versiones integrales?</div>
                    <label class="option-label"><input type="radio" name="carbos_refinados" value="Priorizo opciones 100% integrales, avena natural, quinoa o arroz integral."> Priorizo opciones 100% integrales, avena natural, quinoa o arroz integral.</label>
                    <label class="option-label"><input type="radio" name="carbos_refinados" value="Modero las harinas blancas; las consumo intercaladas con opciones integrales."> Modero las harinas blancas; las consumo intercaladas con opciones integrales.</label>
                    <label class="option-label"><input type="radio" name="carbos_refinados" value="Frecuentemente elijo pan de caja blanco, pastas refinadas y arroz común."> Frecuentemente elijo pan de caja blanco, pastas refinadas y arroz común.</label>
                    <label class="option-label"><input type="radio" name="carbos_refinados" value="Forma diaria baso mi dieta en baguettes, galletas dulces y harinas ultraprocesadas."> Forma diaria baso mi dieta en baguettes, galletas dulces y harinas ultraprocesadas.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">3. ¿Sientes la necesidad imperiosa de comer algo dulce por la tarde?</div>
                    <label class="option-label"><input type="radio" name="carbos_antojos" value="Evito los antojos dulces; mantengo saciedad con comidas bien balanceadas."> Evito los antojos dulces; mantengo saciedad con comidas bien balanceadas.</label>
                    <label class="option-label"><input type="radio" name="carbos_antojos" value="Ocasionalmente busco algo dulce, controlándolo con una porción pequeña de fruta."> Ocasionalmente busco algo dulce, controlándolo con una porción pequeña de fruta.</label>
                    <label class="option-label"><input type="radio" name="carbos_antojos" value="Frecuentemente caigo en antojos de chocolates, dulces o postres cremosos."> Frecuentemente caigo en antojos de chocolates, dulces o postres cremosos.</label>
                    <label class="option-label"><input type="radio" name="carbos_antojos" value="Forma diaria necesito golosinas procesadas para rendir o calmar la ansiedad."> Forma diaria necesito golosinas procesadas para rendir o calmar la ansiedad.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">4. ¿Agregas azúcar refinada o jarabes al café, té o cereales de caja?</div>
                    <label class="option-label"><input type="radio" name="carbos_azucar" value="Evito añadir azúcares; consumo las infusiones al natural o uso stevia pura."> Evito añadir azúcares; consumo las infusiones al natural o uso stevia pura.</label>
                    <label class="option-label"><input type="radio" name="carbos_azucar" value="Modero las cucharadas de azúcar blanca o morena a un máximo de una al día."> Modero las cucharadas de azúcar blanca o morena a un máximo de una al día.</label>
                    <label class="option-label"><input type="radio" name="carbos_azucar" value="Suelo añadir múltiples cucharadas de azúcar o miel a mis bebidas diarias."> Suelo añadir múltiples cucharadas de azúcar o miel a mis bebidas diarias.</label>
                    <label class="option-label"><input type="radio" name="carbos_azucar" value="Forma diaria consumo cereales comerciales escarchados cargados de jarabe de maíz."> Forma diaria consumo cereales comerciales escarchados cargados de jarabe de maíz.</label>
                </div>

                <div class="btn-navigation-container">
                    <button type="button" class="btn-nav" onclick="cambiarPaso(1)">← Atrás</button>
                    <button type="button" class="btn-nav" style="background-color: #2cc175;" onclick="cambiarPaso(3)">Siguiente Sección →</button>
                </div>
            </div>

            <!-- PASO 3 -->
            <div class="form-step" id="paso3">
                <span class="badge-seccion">Paso 3 de 3</span>
                <div class="section-title">Sección 3: Organización de las Comidas</div>

                <div class="question-block">
                    <div class="question-text">1. ¿Omites el desayuno o alguna comida fuerte debido a la falta de tiempo por la escuela o el trabajo?</div>
                    <label class="option-label"><input type="radio" name="org_omitir" value="Me concentro exclusivamente en realizar mis 3 comidas principales a horas fijas."> Me concentro exclusivamente en realizar mis 3 comidas principales a horas fijas.</label>
                    <label class="option-label"><input type="radio" name="org_omitir" value="Reviso notificaciones o pendientes y a veces llego a retrasar mis comidas."> Reviso notificaciones o pendientes y a veces llego a retrasar mis comidas.</label>
                    <label class="option-label"><input type="radio" name="org_omitir" value="Sento ver series y suelo saltarme por completo el desayuno o la cena por falta de tiempo."> Sento ver series y suelo saltarme por completo el desayuno o la cena por falta de tiempo.</label>
                    <label class="option-label"><input type="radio" name="org_omitir" value="No tengo un horario de comidas establecido y omito platos de manera constante."> No tengo un horario de comidas establecido y omito platos de manera constante.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">2. ¿Cuando comes fuera de casa, terminas eligiendo comida rápida por falta de opciones saludables?</div>
                    <label class="option-label"><input type="radio" name="org_calle" value="Priorizo llevar mis propios contenedores con comida preparada balanceada."> Priorizo llevar mis propios contenedores con comida preparada balanceada.</label>
                    <label class="option-label"><input type="radio" name="org_calle" value="Ocasionalmente como fuera, pero busco fondas de comida corrida tradicional."> Ocasionalmente como fuera, pero busco fondas de comida corrida tradicional.</label>
                    <label class="option-label"><input type="radio" name="org_calle" value="Frecuentemente compro tacos, tortas o comida rápida por comodidad."> Frecuentemente compro tacos, tortas o comida rápida por comodidad.</label>
                    <label class="option-label"><input type="radio" name="org_calle" value="Casi todas mis comidas principales son adquiridas en puestos ambulantes o franquicias."> Casi todas mis comidas principales son adquiridas en puestos ambulantes o franquicias.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">3. ¿Tus comidas carecen por completo de verduras o ensaladas frescas?</div>
                    <label class="option-label"><input type="radio" name="org_verduras" value="Consumo diariamente verduras cocidas o ensaladas en comida y cena."> Consumo diariamente verduras cocidas o ensaladas en comida y cena.</label>
                    <label class="option-label"><input type="radio" name="org_verduras" value="A veces consumo vegetales, alternándolos unas 3 veces por semana."> A veces consumo vegetales, alternándolos unas 3 veces por semana.</label>
                    <label class="option-label"><input type="radio" name="org_verduras" value="Rara vez incluyo vegetales en mi plato; prefiero complementos secos."> Rara vez incluyo vegetales en mi plato; prefiero complementos secos.</label>
                    <label class="option-label"><input type="radio" name="org_verduras" value="Excluyo por completo las verduras de mi alimentación por desagrado o costumbre."> Excluyo por completo las verduras de mi alimentación por desagrado o costumbre.</label>
                </div>

                <div class="question-block">
                    <div class="question-text">4. ¿Comes frente a la pantalla (celular o computadora) sin prestar atención a lo que consumes?</div>
                    <label class="option-label"><input type="radio" name="org_pantalla" value="Me concentro exclusivamente en el plato, masticando despacio y de forma consciente."> Me concentro exclusivamente en el plato, masticando despacio y de forma consciente.</label>
                    <label class="option-label"><input type="radio" name="org_pantalla" value="Modero la distracción; ocasionalmente reviso mensajes cortos mientras como."> Modero la distracción; ocasionalmente reviso mensajes cortos mientras como.</label>
                    <label class="option-label"><input type="radio" name="org_pantalla" value="Suelo comer interactuando activamente con videojuegos, redes o videos."> Suelo comer interactuando activamente con videojuegos, redes o videos.</label>
                    <label class="option-label"><input type="radio" name="org_pantalla" value="Mantengo una pantalla encendida siempre; como de forma automática sin medir saciedad."> Mantengo una pantalla encendida siempre; como de forma automática sin medir saciedad.</label>
                </div>

                <div class="btn-navigation-container">
                    <button type="button" class="btn-nav" onclick="cambiarPaso(2)">← Atrás</button>
                    <button type="submit" class="btn-nav" style="background-color: #1b4d3e; margin-top:0; width:auto; padding: 14px 30px;">Finalizar y Enviar 🚀</button>
                </div>
            </div>

        </form>
    </div>

    <script>
        function cambiarPaso(pasoDestino) {
            // Validar que se hayan respondido las preguntas del paso actual antes de avanzar
            if (pasoDestino > 1) {
                const pasoActualId = 'paso' + (pasoDestino - 1);
                const inputsRequeridos = document.getElementById(pasoActualId).querySelectorAll('input[type="radio"]');
                
                // Agrupamos inputs por nombre para validar que cada bloque tenga una selección
                const nombresUnicos = new Set([...inputsRequeridos].map(i => i.name));
                for (let nombre of nombresUnicos) {
                    const radios = document.getElementsByName(nombre);
                    const algunoSeleccionado = [...radios].some(r => r.checked);
                    if (!algunoSeleccionado) {
                        alert("Por favor, responde todas las preguntas de esta sección antes de continuar.");
                        return;
                    }
                }
            }

            // Ocultar todos los pasos y activar el seleccionado
            document.querySelectorAll('.form-step').forEach(step => step.classList.remove('active'));
            document.getElementById('paso' + pasoDestino).classList.add('active');

            // Actualizar el porcentaje de la barra de progreso
            const porcentaje = (pasoDestino / 3) * 100;
            document.getElementById('progressBar').style.width = porcentaje + '%';
            
            // Subir el scroll automáticamente para comodidad del usuario
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    </script>
</body>
</html>