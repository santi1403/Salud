<?php
$rutina = null;
$objetivo = "fuerza";
$experiencia = "principiante";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $objetivo = $_POST['objetivo'];
    $experiencia = $_POST['experiencia'];

    if ($objetivo == "fuerza") {
        $series = ($experiencia == "avanzado") ? "4 series de 6 repeticiones (Peso Alto)" : "3 series de 8 repeticiones (Peso Moderado)";
        $rutina = [
            "Tipo" => "Entrenamiento de Fuerza / Hipertrofia",
            "Ejercicios" => [
                "Sentadillas Libres con Barra" => $series,
                "Press de Banca Plano" => $series,
                "Peso Muerto Rumano" => $series,
                "Remo con Barra para Espalda" => $series
            ],
            "Cardio" => "10-15 minutos de caminata suave al final."
        ];
    } elseif ($objetivo == "perder") {
        $series = ($experiencia == "avanzado") ? "4 series de 15 repeticiones (Ritmo Alto)" : "3 series de 12 repeticiones";
        $rutina = [
            "Tipo" => "Circuito de Quema Calórica y Tonificación",
            "Ejercicios" => [
                "Zancadas (Lunges) Dinámicas" => $series,
                "Flexiones de Pecho (Push-ups)" => $series,
                "Sentadillas con Salto (Jump Squats)" => "3 series de 45 segundos",
                "Plancha Abdominal Estática" => "3 series de 1 minuto"
            ],
            "Cardio" => "25 minutos de HIIT en bicicleta elíptica."
        ];
    } else {
        $rutina = [
            "Tipo" => "Acondicionamiento Físico General",
            "Ejercicios" => [
                "Sentadillas asistidas o libres" => "3 series de 15 repeticiones",
                "Fondos en banco para tríceps" => "3 series de 10 repeticiones",
                "Dominadas asistidas o Jalón al pecho" => "3 series de 12 repeticiones",
                "Elevaciones de piernas para abdomen" => "3 series de 15 repeticiones"
            ],
            "Cardio" => "30 a 45 minutos de trote ligero o natación."
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitMetrics - Diseñador de Rutinas</title>
    <style>
        :root { --primary: #0284c7; --primary-dark: #0369a1; --bg: #f8fafc; --text: #1e293b; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 0; }
        header { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border-bottom: 1px solid #e2e8f0; }
        .nav-container { max-width: 1000px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; }
        .logo { font-size: 22px; font-weight: bold; color: #10b981; text-decoration: none; }
        nav { display: flex; gap: 15px; }
        nav a { text-decoration: none; color: #64748b; font-weight: 600; padding: 8px 16px; border-radius: 6px; transition: all 0.2s; }
        nav a:hover, nav a.active { color: var(--primary); background: #f0f9ff; }
        .main-content { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
        h1 { margin-top: 0; font-size: 28px; text-align: center; color: #0f172a; }
        p.subtitle { text-align: center; color: #64748b; margin-top: -10px; margin-bottom: 30px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px; }
        label { font-size: 14px; font-weight: 600; color: #475569; }
        select { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; background: white; }
        select:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px #bae6fd; }
        button { background: var(--primary); color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; }
        button:hover { background: var(--primary-dark); }
        .routine-box { background: #f0f9ff; padding: 25px; border-radius: 12px; margin-top: 30px; border: 1px solid #bae6fd; }
        .routine-title { color: var(--primary-dark); font-weight: bold; font-size: 20px; margin-top: 0; margin-bottom: 15px; border-bottom: 2px solid #bae6fd; padding-bottom: 8px; }
        ul { padding-left: 20px; margin: 0 0 20px 0; }
        li { margin-bottom: 12px; font-size: 15px; }
        .badge { background: #e0f2fe; color: var(--primary-dark); padding: 4px 8px; border-radius: 4px; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">🌿 FitMetrics</a>
            <nav>
                <a href="index.php">📊 Diagnóstico</a>
                <a href="rutina.php" class="active">🏋️ Rutina Inteligente</a>
                <a href="juego.php">🏃 FitRunner</a>
            </nav>
        </div>
    </header>

    <div class="main-content">
        <div class="card">
            <h1>Prescriptor de Entrenamiento</h1>
            <p class="subtitle">Diseña una rutina optimizada según tu nivel y tus objetivos.</p>
            
            <form method="POST" action="rutina.php">
                <div class="form-group">
                    <label for="objetivo">¿Cuál es tu objetivo principal?</label>
                    <select id="objetivo" name="objetivo">
                        <option value="fuerza" <?php if($objetivo=='fuerza') echo 'selected'; ?>>Ganar Masa Muscular / Fuerza</option>
                        <option value="perder" <?php if($objetivo=='perder') echo 'selected'; ?>>Quemar Grasa / Perder Peso</option>
                        <option value="salud" <?php if($objetivo=='salud') echo 'selected'; ?>>Mejorar Salud / Resistencia Física</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="experiencia">Tu Nivel de Experiencia</label>
                    <select id="experiencia" name="experiencia">
                        <option value="principiante" <?php if($experiencia=='principiante') echo 'selected'; ?>>Principiante (Menos de 6 meses entrenando)</option>
                        <option value="avanzado" <?php if($experiencia=='avanzado') echo 'selected'; ?>>Intermedio / Avanzado (Más de 6 meses constantes)</option>
                    </select>
                </div>
                <button type="submit">Prescribir Mi Rutina</button>
            </form>

            <?php if ($rutina !== null): ?>
                <div class="routine-box">
                    <h3 class="routine-title">📋 Plan Encontrado: <?php echo $rutina['Tipo']; ?></h3>
                    <p style="font-weight:bold; color:#475569; margin-bottom:10px;">Ejercicios Clave:</p>
                    <ul>
                        <?php foreach ($rutina['Ejercicios'] as $ejercicio => $dosificacion): ?>
                            <li>
                                <strong><?php echo $ejercicio; ?>:</strong> 
                                <span class="badge"><?php echo $dosificacion; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="background: white; padding: 12px; border-radius: 6px; border-left: 4px solid var(--primary);">
                        <strong>Sección de Cardio sugerida:</strong> <?php echo $rutina['Cardio']; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>