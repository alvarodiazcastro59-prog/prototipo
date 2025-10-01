<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Analytics.php';

require_login();

$database = new Database();
$db = $database->connect();
$analytics = new Analytics($db);

// KPIs
$kpis = $analytics->getKPIs();

// Datos del mapa
$mapData = $analytics->getGlobalMapData();

include __DIR__ . '/../layout/header.php';
?>

<!-- CSS específico del dashboard -->
<link rel="stylesheet" href="../../assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <i class="icon-dashboard"></i>
            Panel de Control
        </h1>
        <p class="dashboard-subtitle">Resumen ejecutivo de métricas y análisis</p>
    </div>

    <!-- KPIs Section -->
    <section class="kpis-section">
        <h2 class="section-title">Indicadores Clave de Rendimiento</h2>
        <div class="kpis-grid">
            <div class="kpi-card kpi-users">
                <div class="kpi-icon">
                    <i class="icon-users"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value"><?= number_format($kpis['users']) ?></div>
                    <div class="kpi-label">Usuarios Activos</div>
                    <div class="kpi-trend">
                        <span class="trend-up">+12.5%</span>
                    </div>
                </div>
            </div>

<div class="kpi-card kpi-datasets">
    <div class="kpi-icon">
        <i class="icon-database"></i>
    </div>
    <div class="kpi-content">
        <div class="kpi-value"><?= number_format(10) ?></div>
        <div class="kpi-label">Datasets Disponibles</div>
        <div class="kpi-trend">
            <span class="trend-up">+8.3%</span>
        </div>
    </div>
</div>


            <div class="kpi-card kpi-predictions">
                <div class="kpi-icon">
                    <i class="icon-chart"></i>
                </div>
                <div class="kpi-content">
          <div class="kpi-value"><?= number_format(10) ?></div>
                    <div class="kpi-label">Predicciones Generadas</div>
                    <div class="kpi-trend">
                        <span class="trend-up">+24.7%</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="section-header">
            <h2 class="section-title">Distribución Global</h2>
            <div class="section-controls">
                <button class="control-btn active" data-view="map">Vista Mapa</button>
                <button class="control-btn" data-view="list">Vista Lista</button>
            </div>
        </div>
        
        <div class="map-container">
            <div id="map" class="interactive-map">
                <iframe 
                    src="https://ourworldindata.org/grapher/share-of-individuals-using-the-internet?time=latest&tab=map" 
                    loading="lazy" 
                    style="width: 100%; height: 800px; border: 0px none; border-radius: 12px;" 
                    allow="web-share; clipboard-write"
                    title="Distribución Global de Usuarios de Internet">
                </iframe>
            </div>
            
            <div class="map-data-list" style="display: none;">
                <div class="data-grid">
                    <?php foreach ($mapData as $index => $point): ?>
                        <div class="data-point" data-lat="<?= $point['latitude'] ?>" data-lng="<?= $point['longitude'] ?>">
                            <div class="point-header">
                                <h4 class="point-name"><?= htmlspecialchars($point['location_name'] ?? 'Ubicación ' . ($index + 1)) ?></h4>
                                <span class="point-value"><?= number_format($point['value']) ?></span>
                            </div>
                            <div class="point-coords">
                                <span class="coord">Lat: <?= number_format($point['latitude'], 4) ?></span>
                                <span class="coord">Lng: <?= number_format($point['longitude'], 4) ?></span>
                            </div>
                            <div class="point-indicator">
                                <div class="indicator-bar">
                                    <div class="indicator-fill" style="width: <?= min(($point['value'] / 1000) * 100, 100) ?>%"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php if (count($mapData) > 0): ?>
        <div class="map-stats">
            <div class="stat-item">
                <span class="stat-label">Total de ubicaciones:</span>
                <span class="stat-value"><?= count($mapData) ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Valor promedio:</span>
                <span class="stat-value"><?= number_format(array_sum(array_column($mapData, 'value')) / count($mapData), 2) ?></span>
            </div>
            <div class="stat-item">
                <span class="stat-label">Última actualización:</span>
                <span class="stat-value"><?= date('d/m/Y H:i') ?></span>
            </div>
        </div>
        <?php endif; ?>
    </section>

    <!-- Quick Actions -->
    <section class="actions-section">
        <h2 class="section-title">Acciones Rápidas</h2>
        <div class="actions-grid">
            <a href="../data/tables.php" class="action-card">
                <i class="icon-plus"></i>
                <span>Nuevo Dataset</span>
            </a>
            <a href="../regression/predictions.php" class="action-card">
                <i class="icon-brain"></i>
                <span>Generar Predicción</span>
            </a>
            <a href="../charts/comparisons.php" class="action-card">
                <i class="icon-report"></i>
                <span>Ver Reportes</span>
            </a>
            <a href="../maps/global.php" class="action-card">
                <i class="icon-settings"></i>
                <span>Mapa Global</span>
            </a>
        </div>
    </section>
</div>

<script src="../../assets/js/dashboard.js"></script>

<script>
// Toggle entre vista de mapa y lista
document.addEventListener('DOMContentLoaded', function() {
    const controlBtns = document.querySelectorAll('.control-btn');
    const mapView = document.getElementById('map');
    const listView = document.querySelector('.map-data-list');
    
    controlBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remover clase active de todos los botones
            controlBtns.forEach(b => b.classList.remove('active'));
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            // Mostrar/ocultar vistas
            if (this.dataset.view === 'map') {
                mapView.style.display = 'block';
                listView.style.display = 'none';
            } else {
                mapView.style.display = 'none';
                listView.style.display = 'block';
            }
        });
    });
    
    // Animación de conteo para KPIs
    const kpiValues = document.querySelectorAll('.kpi-value');
    kpiValues.forEach(value => {
        const finalValue = parseInt(value.textContent.replace(/,/g, ''));
        let currentValue = 0;
        const increment = finalValue / 50;
        
        const counter = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
                value.textContent = finalValue.toLocaleString();
                clearInterval(counter);
            } else {
                value.textContent = Math.floor(currentValue).toLocaleString();
            }
        }, 30);
    });
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- ============================================================ -->
<!-- CHATBOT INTEGRADO - CÓDIGO AGREGADO A CONTINUACIÓN          -->
<!-- ============================================================ -->

<style>
    /* Estilos del Chatbot */
    #chatbot-button {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        border: none;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        z-index: 999;
    }

    #chatbot-button:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 30px rgba(102, 126, 234, 0.6);
    }

    #chatbot-button svg {
        width: 30px;
        height: 30px;
        fill: white;
    }

    #chatbot-button.active {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    #chatbot-container {
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 400px;
        height: 600px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.15);
        display: none;
        flex-direction: column;
        overflow: hidden;
        z-index: 998;
        animation: slideUp 0.3s ease;
    }

    #chatbot-container.active {
        display: flex;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chat-avatar {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .chat-title h3 {
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 2px 0;
    }

    .chat-status {
        font-size: 12px;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .chat-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 5px;
        opacity: 0.8;
        transition: opacity 0.2s;
        line-height: 1;
    }

    .chat-close:hover {
        opacity: 1;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        background: #f8fafc;
    }

    .message {
        margin-bottom: 16px;
        display: flex;
        gap: 10px;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .message.user {
        flex-direction: row-reverse;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .message.bot .message-avatar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .message.user .message-avatar {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .message-content {
        max-width: 70%;
    }

    .message-bubble {
        padding: 12px 16px;
        border-radius: 18px;
        line-height: 1.5;
        font-size: 14px;
        white-space: pre-wrap;
    }

    .message.bot .message-bubble {
        background: white;
        color: #1e293b;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .message.user .message-bubble {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .message-time {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
        padding: 0 8px;
    }

    .suggestions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }

    .suggestion-chip {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
        color: #475569;
    }

    .suggestion-chip:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .typing-indicator {
        display: flex;
        gap: 4px;
        padding: 12px 16px;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background: #94a3b8;
        border-radius: 50%;
        animation: typing 1.4s infinite;
    }

    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-10px); }
    }

    .chat-input-area {
        padding: 16px;
        background: white;
        border-top: 1px solid #e2e8f0;
    }

    .input-wrapper {
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    #chat-input {
        flex: 1;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 24px;
        font-size: 14px;
        font-family: inherit;
        resize: none;
        max-height: 100px;
        transition: border-color 0.2s;
    }

    #chat-input:focus {
        outline: none;
        border-color: #667eea;
    }

    #send-button {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50%;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s;
        flex-shrink: 0;
    }

    #send-button:hover:not(:disabled) {
        transform: scale(1.05);
    }

    #send-button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    #send-button svg {
        width: 20px;
        height: 20px;
        fill: white;
    }

    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .chat-messages::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    @media (max-width: 480px) {
        #chatbot-container {
            width: 100%;
            height: 100%;
            bottom: 0;
            right: 0;
            border-radius: 0;
        }

        #chatbot-button {
            bottom: 20px;
            right: 20px;
        }
    }
</style>

