<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';

// Si ya está logueado, redirigir al dashboard
if (is_logged_in()) {
    header("Location: " . BASE_URL . "views/home/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | <?= APP_NAME ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(45deg, #0a0a0a, #1a1a2e, #16213e);
            min-height: 100vh;
            font-family: 'Courier New', monospace;
            overflow: hidden;
            position: relative;
        }

        /* Animated background network */
        .network-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.3;
        }

        .node {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #00ff88;
            border-radius: 50%;
            box-shadow: 0 0 10px #00ff88;
            animation: pulse 2s infinite alternate;
        }

        .connection {
            position: absolute;
            height: 1px;
            background: linear-gradient(90deg, transparent, #00ff88, transparent);
            animation: dataFlow 3s linear infinite;
        }

        @keyframes pulse {
            0% { opacity: 0.3; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.5); }
        }

        @keyframes dataFlow {
            0% { opacity: 0; transform: translateX(-100px); }
            50% { opacity: 1; }
            100% { opacity: 0; transform: translateX(100px); }
        }

        /* 3D Container */
        .login-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            perspective: 1000px;
        }

        .login-box {
            background: rgba(20, 20, 35, 0.9);
            border: 2px solid #00ff88;
            border-radius: 15px;
            padding: 40px;
            width: 400px;
            box-shadow: 
                0 0 50px rgba(0, 255, 136, 0.3),
                inset 0 0 50px rgba(0, 255, 136, 0.1);
            transform-style: preserve-3d;
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-box:hover {
            transform: rotateY(5deg) rotateX(5deg);
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #00ff88, #0088ff, #8800ff, #00ff88);
            border-radius: 15px;
            z-index: -1;
            animation: borderGlow 3s linear infinite;
        }

        @keyframes borderGlow {
            0% { filter: hue-rotate(0deg); }
            100% { filter: hue-rotate(360deg); }
        }

        /* Cyber grid overlay */
        .cyber-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 136, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            border-radius: 15px;
            animation: gridMove 4s linear infinite;
        }

        @keyframes gridMove {
            0% { background-position: 0 0; }
            100% { background-position: 20px 20px; }
        }

        h2 {
            color: #00ff88;
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            text-shadow: 0 0 20px #00ff88;
            letter-spacing: 3px;
            animation: titleGlow 2s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            0% { text-shadow: 0 0 20px #00ff88; }
            100% { text-shadow: 0 0 30px #00ff88, 0 0 40px #00ff88; }
        }

        .error {
            color: #ff4444;
            background: rgba(255, 68, 68, 0.1);
            border: 1px solid #ff4444;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            animation: errorPulse 1s ease-in-out;
        }

        @keyframes errorPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        label {
            color: #00ff88;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            letter-spacing: 1px;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            background: rgba(0, 0, 0, 0.7);
            border: 2px solid rgba(0, 255, 136, 0.3);
            border-radius: 8px;
            color: #fff;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
        }

        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #00ff88;
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.4);
            transform: translateZ(10px);
        }

        input[type="email"]::placeholder, input[type="password"]::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .cyber-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #0088ff, #00ff88);
            border: none;
            border-radius: 8px;
            color: #000;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .cyber-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }

        .cyber-button:hover::before {
            left: 100%;
        }

        .cyber-button:hover {
            transform: translateY(-3px) translateZ(20px);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.4);
        }

        .cyber-button:active {
            transform: translateY(0) translateZ(10px);
        }

        /* Floating particles */
        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: #00ff88;
            border-radius: 50%;
            animation: float 6s linear infinite;
        }

        @keyframes float {
            0% { 
                opacity: 0; 
                transform: translateY(100vh) translateX(0) scale(0);
            }
            10% { 
                opacity: 1; 
                transform: translateY(90vh) translateX(10px) scale(1);
            }
            90% { 
                opacity: 1; 
                transform: translateY(10vh) translateX(-10px) scale(1);
            }
            100% { 
                opacity: 0; 
                transform: translateY(0) translateX(0) scale(0);
            }
        }

        /* Loading animation */
        .loading-bar {
            position: absolute;
            bottom: -2px;
            left: 0;
            height: 2px;
            background: linear-gradient(90deg, #00ff88, #0088ff);
            animation: loadingAnimation 2s ease-in-out infinite;
        }

        @keyframes loadingAnimation {
            0%, 100% { width: 0; left: 0; }
            50% { width: 100%; left: 0; }
        }
    </style>
</head>
<body>
    <!-- Animated Network Background -->
    <div class="network-bg" id="networkBg"></div>

    <!-- Floating Particles -->
    <div class="particles-container" id="particlesContainer"></div>

    <div class="login-container">
        <div class="login-box">
            <div class="cyber-grid"></div>
            <div class="loading-bar"></div>
            
            <h2>CYBER ACCESS</h2>
            
            <!-- Error display (PHP integration) -->
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="<?= BASE_URL ?>/public/index.php?controller=auth&action=login" id="loginForm">
                <div class="form-group">
                    <label for="email">NEURAL EMAIL:</label>
                    <input type="email" id="email" name="email" required placeholder="user@cyberspace.net">
                </div>
                
                <div class="form-group">
                    <label for="password">ACCESS KEY:</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••••••">
                </div>
                
                <button type="submit" class="cyber-button">
                    INITIALIZE CONNECTION
                </button>
            </form>
        </div>
    </div>

    <script>
        // Create animated network background
        function createNetworkNodes() {
            const networkBg = document.getElementById('networkBg');
            const nodeCount = 15;
            
            for (let i = 0; i < nodeCount; i++) {
                const node = document.createElement('div');
                node.className = 'node';
                node.style.left = Math.random() * 100 + '%';
                node.style.top = Math.random() * 100 + '%';
                node.style.animationDelay = Math.random() * 2 + 's';
                networkBg.appendChild(node);
                
                // Create connections
                if (i > 0) {
                    const connection = document.createElement('div');
                    connection.className = 'connection';
                    connection.style.left = Math.random() * 100 + '%';
                    connection.style.top = Math.random() * 100 + '%';
                    connection.style.width = Math.random() * 200 + 100 + 'px';
                    connection.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';
                    connection.style.animationDelay = Math.random() * 3 + 's';
                    networkBg.appendChild(connection);
                }
            }
        }

        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particlesContainer');
            
            setInterval(() => {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                particlesContainer.appendChild(particle);
                
                // Remove particle after animation
                setTimeout(() => {
                    particle.remove();
                }, 6000);
            }, 500);
        }

        // Add typing effect to inputs
        function addTypingEffect() {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.style.textShadow = '0 0 10px #00ff88';
                    setTimeout(() => {
                        this.style.textShadow = 'none';
                    }, 200);
                });
            });
        }

        // Form submission with animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = document.querySelector('.cyber-button');
            button.innerHTML = 'CONNECTING...';
            button.style.background = 'linear-gradient(45deg, #ff4444, #ff8888)';
            
            // Simulate loading (remove this in production)
            setTimeout(() => {
                button.innerHTML = 'INITIALIZE CONNECTION';
                button.style.background = 'linear-gradient(45deg, #0088ff, #00ff88)';
            }, 2000);
        });

        // Mouse tracking effect
        document.addEventListener('mousemove', function(e) {
            const loginBox = document.querySelector('.login-box');
            const rect = loginBox.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            
            const rotateX = (y / rect.height) * 10;
            const rotateY = (x / rect.width) * 10;
            
            loginBox.style.transform = `rotateX(${-rotateX}deg) rotateY(${rotateY}deg)`;
        });

        // Initialize everything
        window.addEventListener('load', function() {
            createNetworkNodes();
            createParticles();
            addTypingEffect();
        });

        // Error display function (for PHP integration)
        function showError(message) {
            const errorDisplay = document.getElementById('errorDisplay');
            errorDisplay.textContent = message;
            errorDisplay.style.display = 'block';
        }
    </script>
</body>
</html>