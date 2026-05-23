<?php
$imc = null;
$clasificacion = "";
$calorias_totales = null;

$peso = ""; $altura = ""; $edad = "";
$genero = "masculino"; $actividad = "1.375";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST['peso']);
    $altura = floatval($_POST['altura']) / 100; // cm a metros
    $edad = intval($_POST['edad']);
    $genero = $_POST['genero'];
    $actividad = floatval($_POST['actividad']);

    // 1. Cálculo de IMC
    if ($altura > 0) {
        $imc = $peso / ($altura * $altura);
        if ($imc < 18.5) { $clasificacion = "Bajo peso"; }
        elseif ($imc < 25) { $clasificacion = "Peso normal"; }
        elseif ($imc < 30) { $clasificacion = "Sobrepeso"; }
        else { $clasificacion = "Obesidad"; }
    }

    // 2. Tasa Metabólica Basal
    if ($genero == "masculino") {
        $tmb = 88.362 + (13.397 * $peso) + (4.799 * ($_POST['altura'])) - (5.677 * $edad);
    } else {
        $tmb = 447.593 + (9.247 * $peso) + (3.098 * ($_POST['altura'])) - (4.330 * $edad);
    }

    // 3. Calorías Totales según Actividad
    $calorias_totales = $tmb * $actividad;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitMetrics - Control de Salud</title>
    <style>
        :root { --primary: #10b981; --primary-dark: #059669; --bg: #f8fafc; --text: #1e293b; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 0; }
        header { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border-bottom: 1px solid #e2e8f0; }
        .nav-container { max-width: 1000px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; }
        .logo { font-size: 22px; font-weight: bold; color: var(--primary); text-decoration: none; }
        nav { display: flex; gap: 15px; }
        nav a { text-decoration: none; color: #64748b; font-weight: 600; padding: 8px 16px; border-radius: 6px; transition: all 0.2s; }
        nav a:hover, nav a.active { color: var(--primary); background: #ecfdf5; }
        .main-content { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
        h1 { margin-top: 0; font-size: 28px; text-align: center; color: #0f172a; }
        p.subtitle { text-align: center; color: #64748b; margin-top: -10px; margin-bottom: 30px; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        @media (max-width: 500px) { .grid-form { grid-template-columns: 1fr; } }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full-width { grid-column: span 2; }
        @media (max-width: 500px) { .form-group.full-width { grid-column: span 1; } }
        label { font-size: 14px; font-weight: 600; color: #475569; }
        input, select { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; }
        input:focus, select:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px #d1fae5; }
        button { background: var(--primary); color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px; }
        button:hover { background: var(--primary-dark); }
        .results { background: #f0fdf4; padding: 25px; border-radius: 12px; margin-top: 30px; border: 1px solid #bbf7d0; }
        .metric-group { display: flex; justify-content: space-around; text-align: center; margin-top: 15px; }
        .metric-val { font-size: 28px; font-weight: 800; color: var(--primary-dark); display: block; }
        .metric-lbl { font-size: 12px; color: #475569; text-transform: uppercase; font-weight: bold; }
        .action-box { text-align: center; margin-top: 20px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px dashed #cbd5e1; }
        .btn-link { color: #2563eb; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">🌿 FitMetrics</a>
            <nav>
                <a href="index.php" class="active">📊 Diagnóstico</a>
                <a href="rutina.php">🏋️ Rutina Inteligente</a>
                <a href="juego.php">🏃 FitRunner</a>
            </nav>
        </div>
    </header>

    <div class="main-content">
        <div class="card">
            <h1>Evaluación Antropométrica</h1>
            <p class="subtitle">Calcula tus métricas de salud esenciales en tiempo real.</p>
            
            <form method="POST" action="index.php">
                <div class="grid-form">
                    <div class="form-group">
                        <label for="genero">Género Biológico</label>
                        <select id="genero" name="genero">
                            <option value="masculino" <?php if($genero=='masculino') echo 'selected'; ?>>Masculino</option>
                            <option value="femenino" <?php if($genero=='femenino') echo 'selected'; ?>>Femenino</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edad">Edad (Años)</label>
                        <input type="number" id="edad" name="edad" value="<?php echo htmlspecialchars($edad); ?>" placeholder="Ej: 24" required>
                    </div>
                    <div class="form-group">
                        <label for="peso">Peso Actual (kg)</label>
                        <input type="number" step="any" id="peso" name="peso" value="<?php echo htmlspecialchars($peso); ?>" placeholder="Ej: 72" required>
                    </div>
                    <div class="form-group">
                        <label for="altura">Estatura (cm)</label>
                        <input type="number" id="altura" name="altura" value="<?php echo htmlspecialchars($_POST['altura'] ?? ''); ?>" placeholder="Ej: 170" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="actividad">Nivel de Actividad Diaria</label>
                        <select id="actividad" name="actividad">
                            <option value="1.2" <?php if($actividad=='1.2') echo 'selected'; ?>>Sedentario (Poco o nada de ejercicio)</option>
                            <option value="1.375" <?php if($actividad=='1.375') echo 'selected'; ?>>Ligero (Ejercicio 1-3 días/semana)</option>
                            <option value="1.55" <?php if($actividad=='1.55') echo 'selected'; ?>>Moderado (Ejercicio 3-5 días/semana)</option>
                            <option value="1.725" <?php if($actividad=='1.725') echo 'selected'; ?>>Fuerte (Ejercicio 6-7 días/semana)</option>
                        </select>
                    </div>
                </div>
                <button type="submit">Procesar Información</button>
            </form>

            <?php if ($imc !== null): ?>
                <div class="results">
                    <h3 style="margin-top:0; text-align:center; color:#065f46;">Resultados del Análisis</h3>
                    <div class="metric-group">
                        <div>
                            <span class="metric-val"><?php echo number_format($imc, 1); ?></span>
                            <span class="metric-lbl"><?php echo $clasificacion; ?></span>
                        </div>
                        <div style="border-left: 1px solid #bbf7d0; padding-left:20px;">
                            <span class="metric-val"><?php echo number_format($calorias_totales, 0); ?></span>
                            <span class="metric-lbl">Kcal de Mantenimiento</span>
                        </div>
                    </div>
                    
                    <div class="action-box">
                        <p style="margin:0 0 8px 0; font-size:14px;">¿Quieres saber qué ejercicios hacer según tus metas?</p>
                        <a href="rutina.php" class="btn-link">Ir a Generador de Rutinas →</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>