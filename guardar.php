<?php
include 'db.php';

// 1. Captura y limpieza de datos del formulario
$tutor    = $conn->real_escape_string($_POST['tutor'] ?? '');
$whatsapp = $conn->real_escape_string($_POST['whatsapp'] ?? '');
$hijo     = $conn->real_escape_string($_POST['hijo'] ?? '');
$grado    = $conn->real_escape_string($_POST['grado'] ?? '');

// 2. Cálculo de promedios por área (Basado en tu lógica de diagnóstico)
$p_esp = (($_POST['esp_1'] ?? 0) + ($_POST['esp_2'] ?? 0) + ($_POST['esp_3'] ?? 0)) / 3;
$p_mat = (($_POST['mat_1'] ?? 0) + ($_POST['mat_2'] ?? 0) + ($_POST['mat_3'] ?? 0)) / 3;
$p_tl  = (($_POST['tl_1'] ?? 0) + ($_POST['tl_2'] ?? 0)) / 2;
$p_mem = (($_POST['mem_1'] ?? 0) + ($_POST['mem_2'] ?? 0)) / 2;
$p_ate = (($_POST['ate_1'] ?? 0) + ($_POST['ate_2'] ?? 0)) / 2;
$p_vel = (($_POST['vel_1'] ?? 0) + ($_POST['vel_2'] ?? 0)) / 2;

// 3. Generación de observaciones en formato de lista HTML
$obs_list = "";
if ($p_tl < 8)  $obs_list .= "<li>Se sugiere valoración para Terapia de Lenguaje.</li>";
if ($p_esp < 8) $obs_list .= "<li>Priorizar habilidades de lectoescritura.</li>";
if ($p_mat < 8) $obs_list .= "<li>Reforzar razonamiento matemático.</li>";
if ($p_ate < 8 || $p_mem < 8) {
    $obs_list .= "<li>Se recomienda reforzamiento cognitivo (Atención/Memoria).</li>";
}

// Mensaje por defecto si los resultados son óptimos
if (empty($obs_list)) {
    $obs_list = "<li>Resultados dentro de los parámetros esperados.</li>";
}

// 4. Inserción en la base de datos (Se guarda texto limpio en la DB)
$observaciones_db = $conn->real_escape_string(strip_tags($obs_list));
$sql = "INSERT INTO test_resultados (tutor, whatsapp, hijo, grado, esp_puntos, mat_puntos, cog_memoria, cog_velocidad, cog_atencion, cog_lenguaje, observaciones) 
        VALUES ('$tutor', '$whatsapp', '$hijo', '$grado', '$p_esp', '$p_mat', '$p_mem', '$p_vel', '$p_ate', '$p_tl', '$observaciones_db')";

$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados Diagnóstico - Centro MARPA</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #fdf2f8; padding: 20px; margin: 0; }
        .card { background: white; max-width: 650px; margin: 40px auto; padding: 30px; border-radius: 20px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-top: 8px solid #be185d; }
        .logo { max-width: 150px; margin-bottom: 15px; }
        h2 { color: #7e22ce; margin-bottom: 10px; }
        
        /* Estilos para la lista de observaciones */
        .resumen { text-align: left; background: #fff5f8; padding: 20px; border-radius: 15px; margin: 25px 0; border: 1px dashed #be185d; }
        .resumen ul { margin: 10px 0 0 20px; padding: 0; color: #374151; }
        .resumen li { margin-bottom: 8px; font-size: 0.95em; }
        
        .promo-txt { color: #7e22ce; font-weight: bold; font-size: 1.1em; margin: 20px 0; display: block; }
        .btn-wa { background: #25d366; color: white; padding: 18px 30px; text-decoration: none; border-radius: 50px; font-weight: bold; display: inline-flex; align-items: center; transition: 0.3s; }
        .btn-wa:hover { background: #128c7e; transform: scale(1.02); }
    </style>
</head>
<body>

<div class="card">
    <img src="logo.png" alt="Logo MARPA" class="logo">
    <h2>Resultados de: <?php echo htmlspecialchars($hijo); ?></h2>
    
    <div style="width: 100%; margin: auto;">
        <canvas id="grafico"></canvas>
    </div>

    <div class="resumen">
        <strong style="color:#be185d;">Observaciones del Especialista:</strong>
        <ul>
            <?php echo $obs_list; ?>
        </ul>
    </div>

    <span class="promo-txt">
        "Inicia su reforzamiento cognitivo y asegura su éxito desde $30 la sesion"
    </span>

    <a href="https://wa.me/525571763256?text=Hola Centro MARPA, realicé el test de <?php echo urlencode($hijo); ?>. Me interesa el reforzamiento cognitivo desde $30." class="btn-wa">
        <i class="fab fa-whatsapp"></i>&nbsp; Agendar Cita en WhatsApp
    </a>
</div>

<script>
    const ctx = document.getElementById('grafico');
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Español', 'Matemáticas', 'Lenguaje', 'Memoria', 'Atención', 'Velocidad'],
            datasets: [{
                label: 'Desempeño',
                data: [<?php echo "$p_esp, $p_mat, $p_tl, $p_mem, $p_ate, $p_vel"; ?>],
                backgroundColor: 'rgba(190, 24, 93, 0.2)',
                borderColor: '#be185d',
                pointBackgroundColor: '#7e22ce',
                borderWidth: 2
            }]
        },
        options: { 
            scales: { 
                r: { 
                    min: 0, 
                    max: 10,
                    beginAtZero: true,
                    ticks: { display: false }
                } 
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
</body>
</html>