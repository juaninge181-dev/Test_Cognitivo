<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Diagnóstico - Centro MARPA</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #fdf2f8; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-top: 8px solid #be185d; }
        h1 { color: #7e22ce; text-align: center; font-size: 26px; margin-bottom: 30px; }
        .section-title { color: #be185d; border-bottom: 2px solid #fbcfe8; margin: 25px 0 10px; font-weight: bold; text-transform: uppercase; font-size: 14px; letter-spacing: 1px; }
        .sub-area { color: #7e22ce; font-weight: bold; font-size: 12px; margin: 15px 0 5px; display: block; border-left: 3px solid #7e22ce; padding-left: 8px; background: #f3e8ff; padding: 4px 8px; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 15px; }
        button { width: 100%; padding: 18px; background-color: #be185d; color: white; border: none; border-radius: 8px; font-size: 18px; cursor: pointer; transition: 0.3s; margin-top: 20px; font-weight: bold; }
        button:hover { background-color: #7e22ce; }
        .pregunta { background: #fff5f8; padding: 15px; border-radius: 10px; margin-bottom: 12px; border-left: 5px solid #7e22ce; }
        .pregunta p { margin: 0 0 10px 0; font-weight: 600; color: #444; font-size: 0.95em; }
    </style>
</head>
<body>

<div class="container">
    <h1>Evaluación Diagnóstica (MARPA)</h1>
    <form action="guardar.php" method="POST">
        <div class="section-title">Datos del Alumno</div>
        <input type="text" name="tutor" placeholder="Nombre del Padre o Tutor" onkeypress="return soloLetras(event)" required>
        <input type="tel" name="whatsapp" placeholder="WhatsApp (10 dígitos)" pattern="\d{10}" maxlength="10" required>
        <input type="text" name="hijo" placeholder="Nombre del Alumno" onkeypress="return soloLetras(event)" required>
        
        <select name="grado" id="grado" onchange="mostrarPreguntas()" required>
            <option value="" disabled selected>-- Selecciona el Grado Escolar --</option>
            <optgroup label="Preescolar">
                <option value="1_pre">1º de Preescolar</option>
                <option value="2_pre">2º de Preescolar</option>
                <option value="3_pre">3º de Preescolar</option>
            </optgroup>
            <optgroup label="Primaria">
                <option value="1_pri">1º de Primaria</option>
                <option value="2_pri">2º de Primaria</option>
                <option value="3_pri">3º de Primaria</option>
                <option value="4_pri">4º de Primaria</option>
                <option value="5_pri">5º de Primaria</option>
                <option value="6_pri">6º de Primaria</option>
            </optgroup>
        </select>

        <div id="preguntas-dinamicas"></div>
        <button type="submit">Generar Diagnóstico y Gráfica</button>
    </form>
</div>

<script>
function soloLetras(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key).toLowerCase();
    var letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
    return letras.indexOf(tecla) !== -1;
}

const bancoPreguntas = {
    "1_pre": {
        esp: ["¿Reacciona a su nombre cuando se le llama?", "¿Realiza garabateo libre en el papel?", "¿Nombra objetos comunes de su entorno?"],
        mat: ["¿Identifica el concepto de 'muchos' y 'pocos'?", "¿Explora objetos por su forma y textura?", "¿Coloca piezas grandes en un rompecabezas?"],
        neu: { 
            mem: ["¿Encuentra un objeto que se escondió frente a él?", "¿Imita gestos simples de un adulto?"], 
            ate: ["¿Mantiene interés en un juguete por 2 minutos?", "¿Atiende cuando se le cuenta un cuento corto?"], 
            vel: ["¿Sigue con la mirada objetos en movimiento?", "¿Manipula bloques de construcción con ambas manos?"],
            tl: ["¿Produce sonidos balbuceantes o palabras simples (mamá/papá)?", "¿Utiliza gestos para pedir lo que necesita?"]
        }
    },
    "2_pre": {
        esp: ["¿Identifica sonidos de animales o rimas?", "¿Sostiene el lápiz con agarre de pinza?", "¿Sigue instrucciones de una sola acción?"],
        mat: ["¿Cuenta oralmente del 1 al 5?", "¿Distingue entre círculos y cuadrados?", "¿Agrupa objetos por un solo color?"],
        neu: { 
            mem: ["¿Recuerda dónde guardó sus pertenencias?", "¿Repite canciones cortas de memoria?"], 
            ate: ["¿Termina una actividad de ensartado?", "¿Escucha indicaciones sin interrumpir de inmediato?"], 
            vel: ["¿Recoge juguetes con rapidez al pedírselo?", "¿Arma torres de 4 a 6 cubos con agilidad?"],
            tl: ["¿Utiliza frases de dos palabras?", "¿Se le entiende la mayoría de lo que dice a familiares?"]
        }
    },
    "3_pre": {
        esp: ["¿Reconoce visualmente su nombre escrito?", "¿Copia letras sueltas o trazos circulares?", "¿Relata lo que hizo durante el día?"],
        mat: ["¿Cuenta del 1 al 10 e identifica los números?", "¿Identifica conceptos arriba/abajo y dentro/fuera?", "¿Asocia cantidad con el número escrito?"],
        neu: { 
            mem: ["¿Ejecuta dos instrucciones seguidas?", "¿Recuerda los nombres de sus compañeros?"], 
            ate: ["¿Se mantiene sentado durante una actividad grupal?", "¿Encuentra diferencias simples entre dos dibujos?"], 
            vel: ["¿Recorta papel siguiendo una línea recta?", "¿Reacciona rápido a señales de juego?"],
            tl: ["¿Pronuncia correctamente fonemas simples (m, p, t, k)?", "¿Estructura oraciones sencillas de forma lógica?"]
        }
    },
    "1_pri": {
        esp: ["¿Lee y escribe palabras con sílabas directas?", "¿Escribe oraciones simples con segmentación?", "¿Identifica el inicio y final de un cuento?"],
        mat: ["¿Resuelve sumas y restas de una cifra?", "¿Identifica números hasta el 50?", "¿Completa series numéricas de 2 en 2?"],
        neu: { 
            mem: ["¿Memoriza palabras dictadas al momento?", "¿Recuerda las reglas del salón?"], 
            ate: ["¿Copia del pizarrón sin perderse?", "¿Ignora distracciones en el trabajo?"], 
            vel: ["¿Escribe letras con trazo firme?", "¿Localiza palabras en sopa de letras?"],
            tl: ["¿Pronuncia correctamente sinfones (bl, cl, fl)?", "¿Su lenguaje es fluido y comprensible para desconocidos?"]
        }
    },
    "2_pri": {
        esp: ["¿Lee fluidamente textos breves?", "¿Usa mayúsculas en nombres propios?", "¿Redacta descripciones sencillas?"],
        mat: ["¿Resuelve sumas y restas con transformación?", "¿Identifica unidades y decenas?", "¿Identifica figuras geométricas?"],
        neu: { 
            mem: ["¿Recuerda instrucciones de hace 5 minutos?", "¿Deletrea palabras de 3 sílabas al revés?"], 
            ate: ["¿Detecta errores ortográficos propios?", "¿Atiende explicaciones de 10 minutos?"], 
            vel: ["¿Resuelve cálculos mentales rápidos?", "¿Termina de copiar a tiempo?"],
            tl: ["¿Ha logrado consolidar el fonema /r/ vibrante?", "¿Muestra una adecuada entonación al leer o hablar?"]
        }
    },
    "3_pri": {
        esp: ["¿Identifica sustantivos y verbos?", "¿Emplea punto y coma correctamente?", "¿Resume lecturas de una página?"],
        mat: ["¿Domina tablas de multiplicar?", "¿Resuelve problemas de reparto?", "¿Identifica fracciones simples?"],
        neu: { 
            mem: ["¿Recuerda datos específicos de lecturas?", "¿Maneja información numérica?"], 
            ate: ["¿Organiza materiales antes de clase?", "¿Sigue hilos de conversación complejos?"], 
            vel: ["¿Escribe párrafos con rapidez?", "¿Cambia de actividad sin desorientación?"],
            tl: ["¿Muestra fluidez verbal sin bloqueos o repeticiones?", "¿Articula palabras complejas de forma clara?"]
        }
    },
    "4_pri": {
        esp: ["¿Distingue lenguaje formal e informal?", "¿Usa nexos para unir oraciones?", "¿Identifica sentido figurado?"],
        mat: ["¿Realiza divisiones de dos cifras?", "¿Suma y resta fracciones?", "¿Calcula perímetros?"],
        neu: { 
            mem: ["¿Recuerda eventos históricos aprendidos?", "¿Mantiene pasos de experimentos?"], 
            ate: ["¿Identifica detalles en mapas?", "¿Trabaja autónomo por 20 minutos?"], 
            vel: ["¿Lee en voz alta con entonación?", "¿Toma notas mientras se explica?"],
            tl: ["¿Tiene un vocabulario amplio acorde a su edad?", "¿Organiza sus ideas oralmente con coherencia sintáctica?"]
        }
    },
    "5_pri": {
        esp: ["¿Escribe textos narrativos coherentes?", "¿Aplica reglas de acentuación?", "¿Analiza veracidad de noticias?"],
        mat: ["¿Resuelve decimales?", "¿Calcula áreas?", "¿Interpreta gráficas de barras?"],
        neu: { 
            mem: ["¿Memoriza conceptos técnicos?", "¿Organiza agendas de tareas?"], 
            ate: ["¿Filtra información relevante?", "¿Revisa sus propios exámenes?"], 
            vel: ["¿Realiza operaciones complejas ágil?", "¿Escribe legible bajo presión?"],
            tl: ["¿Utiliza conectores discursivos en su lenguaje oral?", "¿Adapta su registro lingüístico al contexto social?"]
        }
    },
    "6_pri": {
        esp: ["¿Elabora reportes estructurados?", "¿Distingue opiniones y datos?", "¿Emplea tiempos verbales?"],
        mat: ["¿Calcula porcentajes y regla de tres?", "¿Involucra volumen?", "¿Maneja plano cartesiano?"],
        neu: { 
            mem: ["¿Sintetiza clases mentalmente?", "¿Aplica conocimientos previos?"], 
            ate: ["¿Se concentra en tareas abstractas?", "¿Planifica proyectos largos?"], 
            vel: ["¿Procesa instrucciones complejas?", "¿Fluidez verbal avanzada en debates?"],
            tl: ["¿Argumenta posturas con claridad y fluidez?", "¿Su articulación es precisa en discursos prolongados?"]
        }
    }
};

function mostrarPreguntas() {
    const grado = document.getElementById('grado').value;
    const div = document.getElementById('preguntas-dinamicas');
    div.innerHTML = "";
    if (!grado || !bancoPreguntas[grado]) return;

    const p = bancoPreguntas[grado];
    let html = "";

    html += `<div class="section-title">Lenguajes</div>`;
    p.esp.forEach((txt, i) => html += crearPregunta(`esp_${i+1}`, txt));

    html += `<div class="section-title">Pensamiento Matemático</div>`;
    p.mat.forEach((txt, i) => html += crearPregunta(`mat_${i+1}`, txt));

    html += `<div class="section-title">Perfil Neuropsicológico</div>`;
    
    html += `<span class="sub-area">Terapia de Lenguaje (Fonética/Fluidez)</span>`;
    p.neu.tl.forEach((txt, i) => html += crearPregunta(`tl_${i+1}`, txt));

    html += `<span class="sub-area">Memoria de Trabajo</span>`;
    p.neu.mem.forEach((txt, i) => html += crearPregunta(`mem_${i+1}`, txt));

    html += `<span class="sub-area">Atención</span>`;
    p.neu.ate.forEach((txt, i) => html += crearPregunta(`ate_${i+1}`, txt));

    html += `<span class="sub-area">Velocidad de Procesamiento</span>`;
    p.neu.vel.forEach((txt, i) => html += crearPregunta(`vel_${i+1}`, txt));

    div.innerHTML = html;
}

function crearPregunta(name, texto) {
    return `<div class="pregunta"><p>${texto}</p><select name="${name}" required><option value="" disabled selected>-- Elige --</option><option value="10">Logrado (10)</option><option value="7">En proceso (7)</option><option value="4">Requiere apoyo (4)</option></select></div>`;
}
</script>
</body>
</html>