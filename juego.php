<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitMetrics - FitRunner</title>
    <style>
        :root { --primary: #f43f5e; --primary-dark: #e11d48; --bg: #f8fafc; --text: #1e293b; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 0; }
        
        header { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border-bottom: 1px solid #e2e8f0; }
        .nav-container { max-width: 1000px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; }
        .logo { font-size: 22px; font-weight: bold; color: #10b981; text-decoration: none; }
        nav { display: flex; gap: 15px; }
        nav a { text-decoration: none; color: #64748b; font-weight: 600; padding: 8px 16px; border-radius: 6px; transition: all 0.2s; }
        nav a:hover, nav a.active { color: var(--primary); background: #fff1f2; }

        .main-content { max-width: 700px; margin: 40px auto; padding: 0 20px; text-align: center; }
        .card { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
        h1 { margin-top: 0; font-size: 28px; color: #0f172a; }
        p.subtitle { color: #64748b; margin-top: -10px; margin-bottom: 20px; }
        
        #gameCanvas { background: #f1f5f9; border: 2px solid #cbd5e1; border-radius: 8px; display: block; margin: 0 auto; max-width: 100%; }
        .instructions { margin-top: 15px; font-size: 14px; color: #64748b; font-weight: 600; }
        .btn-restart { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 15px; display: none; }
        .btn-restart:hover { background: var(--primary-dark); }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">🌿 FitMetrics</a>
            <nav>
                <a href="index.php">📊 Diagnóstico</a>
                <a href="rutina.php">🏋️ Rutina Inteligente</a>
                <a href="juego.php" class="active">🏃 FitRunner</a>
            </nav>
        </div>
    </header>

    <div class="main-content">
        <div class="card">
            <h1>FitRunner Mini-Game</h1>
            <p class="subtitle">¡Mantente activo esquivando la comida chatarra!</p>
            
            <canvas id="gameCanvas" width="600" height="200"></canvas>
            <p class="instructions">Presiona la barra <strong>ESPACIADORA</strong> o <strong>TOCA LA PANTALLA</strong> para saltar.</p>
            <button class="btn-restart" id="restartBtn" onclick="resetGame()">Jugar de Nuevo</button>
        </div>
    </div>

    <script>
        const canvas = document.getElementById("gameCanvas");
        const ctx = canvas.getContext("2d");
        const restartBtn = document.getElementById("restartBtn");

        let score = 0;
        let gameOver = false;
        let gameSpeed = 5;

        const runner = {
            x: 50,
            y: 140,
            width: 25,
            height: 40,
            vy: 0,
            gravity: 0.6,
            jumpForce: -12,
            isJumping: false
        };

        let obstacles = [];
        let spawnTimer = 0;

        function spawnObstacle() {
            const height = Math.floor(Math.random() * 20) + 25;
            obstacles.push({
                x: canvas.width,
                y: 180 - height,
                width: 20,
                height: height
            });
        }

        function jump() {
            if (!runner.isJumping && !gameOver) {
                runner.vy = runner.jumpForce;
                runner.isJumping = true;
            }
        }

        window.addEventListener("keydown", (e) => {
            if (e.code === "Space") { e.preventDefault(); jump(); }
        });
        canvas.addEventListener("touchstart", (e) => {
            e.preventDefault(); jump();
        });

        function update() {
            if (gameOver) return;

            runner.vy += runner.gravity;
            runner.y += runner.vy;

            if (runner.y > 140) {
                runner.y = 140;
                runner.vy = 0;
                runner.isJumping = false;
            }

            spawnTimer++;
            if (spawnTimer > Math.random() * 40 + 70) { 
                spawnObstacle();
                spawnTimer = 0;
            }

            for (let i = obstacles.length - 1; i >= 0; i--) {
                obstacles[i].x -= gameSpeed;

                if (
                    runner.x < obstacles[i].x + obstacles[i].width &&
                    runner.x + runner.width > obstacles[i].x &&
                    runner.y < obstacles[i].y + obstacles[i].height &&
                    runner.y + runner.height > obstacles[i].y
                ) {
                    gameOver = true;
                    restartBtn.style.display = "inline-block";
                }

                if (obstacles[i].x + obstacles[i].width < 0) {
                    obstacles.splice(i, 1);
                    score++;
                    if (score % 5 === 0) gameSpeed += 0.5;
                }
            }
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = "#cbd5e1";
            ctx.fillRect(0, 180, canvas.width, 2);

            ctx.fillStyle = "#10b981";
            ctx.fillRect(runner.x, runner.y, runner.width, runner.height);

            ctx.fillStyle = "#ef4444";
            obstacles.forEach(obs => {
                ctx.fillRect(obs.x, obs.y, obs.width, obs.height);
            });

            ctx.fillStyle = "#1e293b";
            ctx.font = "bold 16px sans-serif";
            ctx.fillText("Puntos: " + score, 20, 30);

            if (gameOver) {
                ctx.fillStyle = "rgba(0, 0, 0, 0.5)";
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = "white";
                ctx.font = "bold 24px sans-serif";
                ctx.textAlign = "center";
                ctx.fillText("¡GAME OVER!", canvas.width / 2, canvas.height / 2);
                ctx.font = "16px sans-serif";
                ctx.fillText("Puntaje final: " + score, canvas.width / 2, (canvas.height / 2) + 30);
                ctx.textAlign = "left";
            }
        }

        function gameLoop() {
            update();
            draw();
            requestAnimationFrame(gameLoop);
        }

        function resetGame() {
            score = 0;
            gameOver = false;
            gameSpeed = 5;
            obstacles = [];
            spawnTimer = 0;
            runner.y = 140;
            restartBtn.style.display = "none";
        }

        gameLoop();
    </script>
</body>
</html>