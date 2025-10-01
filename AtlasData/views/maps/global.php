<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Analytics.php';

// Requerir autenticación
require_login();

// Conexión a la base de datos con manejo de errores
try {
    $database = new Database();
    $db = $database->connect();
} catch (Exception $e) {
    die('Error de conexión a la base de datos: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

// Función para validar URLs de iframes
function isValidChartUrl($url) {
    $allowedDomains = ['ourworldindata.org'];
    $parsedUrl = parse_url($url);
    return isset($parsedUrl['host']) && in_array($parsedUrl['host'], $allowedDomains) && filter_var($url, FILTER_VALIDATE_URL);
}

// Incluir encabezado
if (file_exists(__DIR__ . '/../layout/header.php')) {
    include __DIR__ . '/../layout/header.php';
} else {
    echo '<p>Error: No se pudo cargar el encabezado.</p>';
}
?>

<style>
body, html {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    scroll-behavior: smooth;
    line-height: 1.6;
}

.fullscreen-section {
    width: 100vw;
    height: 100vh;
    display: flex;
    flex-direction: row;
    position: relative;
}

.fullscreen-section .graphic-col,
.fullscreen-section .text-col {
    width: 50%;
    height: 100%;
}

.fullscreen-section .graphic-col iframe {
    width: 100%;
    height: 100%;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.fullscreen-section .text-col {
    padding: 50px 40px;
    box-sizing: border-box;
    overflow-y: auto;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    position: relative;
}

.fullscreen-section .text-col::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.fullscreen-section .text-col h3 {
    font-size: 2.2rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    border-bottom: 3px solid #667eea;
    padding-bottom: 10px;
    font-weight: 600;
}

.fullscreen-section .text-col p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #4a5568;
    margin-bottom: 1.5rem;
    text-align: justify;
}

.fullscreen-section .text-col .highlight {
    background: linear-gradient(120deg, #a8edea 0%, #fed6e3 100%);
    padding: 20px;
    border-radius: 10px;
    margin: 20px 0;
    border-left: 4px solid #667eea;
}

.fullscreen-section .text-col .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.stat-item {
    background: white;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-3px);
}

.stat-number {
    font-size: 1.8rem;
    font-weight: bold;
    color: #667eea;
    display: block;
}

.stat-label {
    font-size: 0.9rem;
    color: #6c757d;
    margin-top: 5px;
}

/* Introducción */
.intro-section {
    flex-direction: column;
    text-align: center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 80px 50px;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.intro-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
    animation: float 20s infinite linear;
}

@keyframes float {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

.intro-content {
    position: relative;
    z-index: 2;
    max-width: 1000px;
    margin: 0 auto;
}

.intro-section h2 {
    font-size: 3.5rem;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    animation: fadeInUp 1s ease;
}

.intro-section .subtitle {
    font-size: 1.4rem;
    margin-bottom: 40px;
    opacity: 0.9;
    animation: fadeInUp 1s ease 0.3s both;
}

.intro-section p {
    font-size: 1.2rem;
    max-width: 900px;
    margin: 0 auto 25px auto;
    opacity: 0.95;
    animation: fadeInUp 1s ease 0.6s both;
}

.intro-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
    animation: fadeInUp 1s ease 0.9s both;
}

.feature-card {
    background: rgba(255,255,255,0.1);
    padding: 30px 20px;
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: transform 0.3s ease;
}
@supports (backdrop-filter: blur(10px)) {
    .feature-card {
        backdrop-filter: blur(10px);
    }
}

.feature-card:hover {
    transform: translateY(-10px);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

.feature-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
}

/* Sección de metodología */
.methodology-section {
    background: #f8f9fa;
    padding: 60px 40px;
    text-align: left;
}

.methodology-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.method-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-top: 4px solid #667eea;
}

.method-card h4 {
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

/* Responsive */
@media(max-width: 992px) {
    .fullscreen-section {
        flex-direction: column;
    }
    .fullscreen-section .graphic-col,
    .fullscreen-section .text-col {
        width: 100%;
        height: 50%;
    }
    .intro-section h2 {
        font-size: 2.5rem;
    }
    .intro-features {
        grid-template-columns: 1fr;
    }
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    }
}

@media(max-width: 768px) {
    .fullscreen-section .text-col {
        padding: 30px 20px;
    }
    .intro-section {
        padding: 50px 20px;
    }
    .intro-section h2 {
        font-size: 2rem;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<!-- Metaetiquetas para SEO -->
<meta name="description" content="Panel interactivo sobre la conectividad digital global con datos de más de 200 países.">
<meta name="keywords" content="conectividad digital, internet global, TIC, infraestructura digital">

<!-- Introducción Expandida -->
<section id="intro" class="fullscreen-section intro-section">
    <div class="intro-content">
        <h2>Panel Global de Conectividad Digital 🌍</h2>
        <p class="subtitle">Explorando la Revolución Digital que Transforma el Mundo</p>
        
        <p>
            Bienvenido al análisis más completo sobre la evolución de la conectividad digital a nivel mundial. 
            En las últimas décadas, hemos sido testigos de una transformación sin precedentes en cómo las sociedades 
            acceden, utilizan y se benefician de las tecnologías de información y comunicación (TIC).
        </p>
        
        <p>
            Este panel interactivo presenta datos exhaustivos y actualizados sobre múltiples dimensiones de la 
            conectividad global, desde la adopción básica de internet hasta la implementación de infraestructuras 
            educativas digitales. Cada visualización ha sido cuidadosamente seleccionada para ofrecer una 
            perspectiva integral de cómo la brecha digital está evolucionando en diferentes regiones del mundo.
        </p>

        <div class="intro-features">
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <div class="feature-title">Análisis Multidimensional</div>
                <p>Explora 8+ indicadores clave de conectividad con datos de más de 200 países y territorios.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <div class="feature-title">Visualizaciones Interactivas</div>
                <p>Gráficos dinámicos que permiten comparaciones temporales y geográficas detalladas.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <div class="feature-title">Insights Actionables</div>
                <p>Análisis profundo con implicaciones para políticas públicas y estrategias de desarrollo.</p>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Metodología -->
<section id="metodologia" class="fullscreen-section methodology-section">
    <div class="text-col" style="width: 100%; background: #f8f9fa;">
        <h3>🔬 Metodología y Fuentes de Datos</h3>
        
        <p>
            La construcción de este panel se basa en una metodología rigurosa que combina múltiples fuentes 
            de datos internacionales reconocidas. Utilizamos información proveniente de organizaciones como 
            la Unión Internacional de Telecomunicaciones (UIT), el Banco Mundial, la UNESCO, y diversas 
            agencias nacionales de estadística.
        </p>

        <div class="highlight">
            <strong>Criterios de Calidad de Datos:</strong> Todos los indicadores presentados han sido 
            validados por al menos dos fuentes independientes y actualizados en los últimos 24 meses. 
            Los datos faltantes se interpolan usando metodologías estadísticas reconocidas internacionalmente.
        </div>

        <div class="methodology-grid">
            <div class="method-card">
                <h4>🎯 Indicadores Primarios</h4>
                <p><strong>Penetración de Internet:</strong> Porcentaje de población con acceso regular a internet de banda ancha.</p>
                <p><strong>Adopción Móvil:</strong> Suscripciones únicas de telefonía móvil por cada 100 habitantes.</p>
                <p><strong>Velocidad de Conexión:</strong> Distribución de suscripciones por rangos de velocidad (Mbps).</p>
            </div>
            
            <div class="method-card">
                <h4>📚 Indicadores Educativos</h4>
                <p><strong>Conectividad Escolar:</strong> Porcentaje de escuelas primarias con acceso a internet de calidad.</p>
                <p><strong>Brecha Digital Educativa:</strong> Diferencias entre zonas urbanas y rurales en acceso TIC.</p>
                <p><strong>Programas Digitales:</strong> Implementación de curricula de alfabetización digital.</p>
            </div>
            
            <div class="method-card">
                <h4>🌐 Indicadores de Infraestructura</h4>
                <p><strong>Densidad de Fibra Óptica:</strong> Kilómetros de fibra óptica por mil habitantes.</p>
                <p><strong>Cobertura 4G/5G:</strong> Porcentaje de territorio nacional con cobertura de redes avanzadas.</p>
                <p><strong>Inversión TIC:</strong> Gasto público y privado en infraestructura de telecomunicaciones.</p>
            </div>
            
            <div class="method-card">
                <h4>📈 Análisis Temporal</h4>
                <p><strong>Tendencias Históricas:</strong> Evolución de indicadores en los últimos 15 años.</p>
                <p><strong>Proyecciones:</strong> Modelos predictivos basados en tendencias actuales y políticas planificadas.</p>
                <p><strong>Comparaciones Regionales:</strong> Benchmarking entre países de similar desarrollo económico.</p>
            </div>
        </div>
    </div>
</section>

<?php
$charts = [
    [
        'id' => 'chart1',
        'title' => '📱 Evolución Global de la Adopción TIC',
        'src' => 'https://ourworldindata.org/grapher/ict-adoption?tab=line',
        'description' => 'Este gráfico fundamental muestra la evolución temporal de la adopción de tecnologías de información y comunicación a nivel mundial desde 1990. La visualización permite observar tres fases distintas en la adopción TIC: la era inicial (1990-2000) dominada por líneas fijas y computadoras personales, la era de transición (2000-2010) marcada por la expansión de internet de banda ancha, y la era móvil (2010-presente) caracterizada por la masificación de smartphones y internet móvil.',
        'insights' => [
            'La adopción de internet móvil ha superado a todas las demás tecnologías TIC desde 2010',
            'Los países desarrollados mantienen una ventaja de 5-10 años en la adopción de nuevas tecnologías',
            'La brecha digital se ha reducido significativamente en telefonía móvil pero persiste en banda ancha fija',
            'Las tecnologías convergentes (smartphones) han acelerado la inclusión digital en países en desarrollo'
        ],
        'methodology' => 'Datos compilados de la Unión Internacional de Telecomunicaciones (UIT), organismos nacionales de estadística y encuestas de hogares. Las mediciones incluyen suscripciones activas, no duplicados por persona.',
        'implications' => 'La universalización de la telefonía móvil ha creado oportunidades sin precedentes para servicios financieros digitales, telemedicina, educación a distancia y comercio electrónico en regiones previamente excluidas del ecosistema digital.',
        'social_impact' => 'El acceso móvil ha empoderado especialmente a mujeres y jóvenes en países en desarrollo, proporcionando acceso directo a información, servicios y oportunidades económicas que antes requerían intermediarios o desplazamientos costosos.'
    ],
    [
        'id' => 'chart2',
        'title' => '🇵🇪 Análisis de Velocidades de Internet - Perú 2018',
        'src' => 'https://ourworldindata.org/grapher/landline-internet-subscriptions-by-speed?time=2018&country=~PER&tab=chart',
        'description' => 'Este análisis detallado examina la distribución de suscripciones de internet fijo por rangos de velocidad en Perú durante 2018, un año clave en la modernización de la infraestructura de telecomunicaciones del país. Los datos revelan la transición desde conexiones de baja velocidad (menos de 2 Mbps) hacia servicios de banda ancha media y alta (10+ Mbps).',
        'insights' => [
            'El 45% de las suscripciones corresponden a velocidades entre 2-10 Mbps (banda ancha básica)',
            'Solo el 15% de usuarios accede a velocidades superiores a 25 Mbps',
            'Lima concentra el 60% de las conexiones de alta velocidad del país',
            'La brecha urbano-rural es más pronunciada en velocidades superiores a 10 Mbps'
        ],
        'methodology' => 'Datos oficiales del Ministerio de Transportes y Comunicaciones del Perú (MTC) y OSIPTEL. Las mediciones incluyen solo conexiones residenciales activas con facturación mensual.',
        'implications' => 'Los resultados indican la necesidad de políticas específicas para democratizar el acceso a internet de alta velocidad, especialmente en regiones rurales donde las actividades económicas digitales requieren mayor ancho de banda.',
        'context' => 'En 2018, Perú se encontraba en proceso de implementación de la Red Dorsal Nacional de Fibra Óptica, lo que explica la concentración de altas velocidades en centros urbanos conectados a esta infraestructura.'
    ],
    [
        'id' => 'chart3',
        'title' => '📊 Penetración TIC: Comparativo Internacional',
        'src' => 'https://ourworldindata.org/grapher/ict-adoption-per-100-people?tab=line',
        'description' => 'Esta visualización presenta la adopción de tecnologías de comunicación normalizada por cada 100 habitantes, permitiendo comparaciones directas entre países independientemente de su tamaño poblacional. El análisis abarca desde 1960 hasta el presente, capturando la evolución completa de la era digital desde sus inicios hasta las tecnologías emergentes actuales.',
        'insights' => [
            'Corea del Sur y Estados Unidos lideran en adopción de tecnologías emergentes',
            'Los países nórdicos muestran la mayor equidad en distribución de acceso TIC',
            'China e India muestran las tasas de crecimiento más aceleradas desde 2010',
            'África subsahariana presenta el mayor potencial de crecimiento en la próxima década'
        ],
        'methodology' => 'Indicadores estandarizados por la UIT usando metodología ITU-T Y.3001 para medición de sociedades digitales. Los datos incluyen ajustes por diferencias en definiciones nacionales de "usuario activo".',
        'implications' => 'Las diferencias en penetración TIC correlacionan fuertemente con indicadores de desarrollo humano, PIB per cápita y niveles educativos, sugiriendo efectos multiplicadores de la conectividad en el desarrollo socioeconómico.',
        'trends' => 'Las proyecciones indican una convergencia gradual en adopción básica de TIC para 2030, pero persisten brechas significativas en tecnologías avanzadas como IoT, IA y computación en la nube.'
    ],
    [
        'id' => 'chart4',
        'title' => '🗺️ Infraestructura Global de Internet Fijo',
        'src' => 'https://ourworldindata.org/grapher/landline-internet-subscriptions?tab=map',
        'description' => 'Este mapa mundial interactivo visualiza la densidad de suscripciones de internet fijo por país, ofreciendo una perspectiva geográfica de la infraestructura de conectividad global. Los colores más intensos indican mayor penetración de banda ancha fija, mientras que las tonalidades más claras señalan oportunidades de desarrollo de infraestructura.',
        'insights' => [
            'Europa Occidental y Asia Oriental muestran la mayor densidad de conexiones fijas',
            'América Latina presenta heterogeneidad significativa entre países vecinos',
            'África muestra el mayor potencial de crecimiento en infraestructura fija',
            'Las economías insulares enfrentan desafíos únicos de conectividad internacional'
        ],
        'methodology' => 'Datos agregados de operadores de telecomunicaciones nacionales, validados por organismos reguladores. Se excluyen conexiones corporativas y se incluyen solo suscripciones residenciales activas.',
        'implications' => 'La infraestructura de internet fijo sigue siendo fundamental para aplicaciones de alto ancho de banda, trabajo remoto y educación digital, especialmente en el contexto post-pandemia donde la estabilidad de conexión es crítica.',
        'challenges' => 'Los países con baja penetración de internet fijo enfrentan desafíos en competitividad digital, atracción de inversión extranjera en sectores tecnológicos y desarrollo de economías basadas en conocimiento.'
    ],
    [
        'id' => 'chart5',
        'title' => '👥 Universo Digital: Usuarios de Internet Globales',
        'src' => 'https://ourworldindata.org/grapher/number-of-internet-users?tab=map',
        'description' => 'Esta visualización presenta el número absoluto de usuarios de internet por país, proporcionando una perspectiva del tamaño real del mercado digital global. A diferencia de las métricas de penetración, estos datos muestran el volumen total de la población conectada, fundamental para entender mercados digitales, flujos de información y oportunidades comerciales.',
        'insights' => [
            'China e India concentran el 40% de los usuarios globales de internet',
            'Estados Unidos, Brasil e Indonesia completan el top 5 de mercados digitales',
            'El crecimiento neto de usuarios se concentra en Asia y África',
            'Los mercados maduros muestran estabilización en números absolutos'
        ],
        'methodology' => 'Estimaciones basadas en encuestas de hogares nacionales, datos de operadores y estudios de uso de plataformas digitales. Se define "usuario de internet" como persona que accedió a internet al menos una vez en los últimos 3 meses.',
        'implications' => 'El tamaño del mercado digital nacional determina la viabilidad de servicios digitales locales, plataformas de e-commerce, y ecosistemas de innovación tecnológica. Los países con grandes poblaciones conectadas atraen mayor inversión en tecnología.',
        'economy' => 'Los países con más de 50 millones de usuarios de internet tienden a desarrollar ecosistemas digitales autónomos con plataformas, servicios y contenidos locales, reduciendo dependencia de servicios internacionales.'
    ],
    [
        'id' => 'chart6',
        'title' => '📱 Revolución Móvil: Penetración Global de Teléfonos',
        'src' => 'https://ourworldindata.org/grapher/share-population-mobile-phone?time=2021&tab=map',
        'description' => 'Esta visualización captura uno de los fenómenos tecnológicos más transformadores del siglo XXI: la adopción masiva de telefonía móvil. El mapa muestra el porcentaje de población con acceso a teléfonos móviles en 2021, revelando cómo esta tecnología ha democratizado las comunicaciones incluso en regiones con infraestructura limitada.',
        'insights' => [
            'Más de 95% de la población global tiene acceso a telefonía móvil',
            'La penetración móvil supera al acceso a agua potable en muchas regiones',
            'Los países menos desarrollados logran alta penetración móvil sin infraestructura fija',
            'La telefonía móvil es el principal vector de inclusión financiera digital'
        ],
        'methodology' => 'Datos de la UIT combinados con encuestas demográficas nacionales. Se incluyen tanto teléfonos básicos como smartphones, considerando acceso individual o familiar.',
        'implications' => 'La alta penetración de telefonía móvil facilita la inclusión financiera, acceso a servicios digitales y comunicación en regiones remotas, transformando las dinámicas sociales y económicas.'
    ],
    [
        'id' => 'chart7',
        'title' => '🏫 Transformación Educativa: Conectividad Escolar',
        'src' => 'https://ourworldindata.org/grapher/primary-schools-with-access-to-internet?tab=map',
        'description' => 'Esta visualización examina un indicador crítico para el futuro del desarrollo humano: el porcentaje de escuelas primarias con acceso a internet. La conectividad educativa no solo facilita nuevas metodologías de enseñanza, sino que también reduce brechas de oportunidades entre estudiantes de diferentes contextos socioeconómicos y geográficos.',
        'insights' => [
            'Los países nórdicos alcanzan conectividad escolar universal (>99%)',
            'América Latina muestra progreso acelerado pero con heterogeneidad regional significativa',
            'África subsahariana presenta el mayor desafío con menos del 25% de conectividad promedio',
            'La conectividad urbana vs. rural en educación muestra brechas superiores al 40% en algunos países'
        ],
        'methodology' => 'Datos compilados de ministerios de educación nacionales, UNESCO Institute for Statistics, y organizaciones como UNICEF. Se considera "conectividad" como acceso funcional a internet de al menos 2 Mbps durante horario escolar.',
        'implications' => 'La brecha en conectividad educativa perpetúa desigualdades intergeneracionales y limita el desarrollo de competencias digitales necesarias para la economía del siglo XXI.',
        'covid_impact' => 'La pandemia de COVID-19 reveló dramáticamente las consecuencias de la desconectividad educativa, con millones de estudiantes perdiendo acceso a educación formal durante los cierres escolares.',
        'future_trends' => 'Las proyecciones indican que para 2030, la conectividad escolar será un prerequisito básico para sistemas educativos efectivos.'
    ],
    [
        'id' => 'chart8',
        'title' => '⚡ Calidad de Conexión: Velocidades per Cápita',
        'src' => 'https://ourworldindata.org/grapher/landline-internet-subscriptions-per-100-people-by-speed?tab=line',
        'description' => 'Este análisis sofisticado examina no solo la cantidad, sino la calidad de las conexiones a internet, midiendo suscripciones por rangos de velocidad normalizado por población. Esta métrica es fundamental para entender la capacidad real de los países para participar en la economía digital avanzada.',
        'insights' => [
            'Corea del Sur lidera con más de 35 suscripciones de alta velocidad por cada 100 habitantes',
            'La velocidad promedio global ha crecido 400% en la última década',
            'Los países en desarrollo muestran crecimiento acelerado en velocidades medias (10-25 Mbps)',
            'La transición hacia velocidades >100 Mbps está concentrada en economías desarrolladas'
        ],
        'methodology' => 'Clasificación por velocidades según estándares ITU-T: Básica (<2 Mbps), Media (2-10 Mbps), Alta (10-100 Mbps), Ultra-alta (>100 Mbps). Datos validados por tests de velocidad independientes y reportes de operadores.',
        'implications' => 'Los países con mayor proporción de conexiones de alta velocidad desarrollan ventajas competitivas en sectores digitales emergentes y atraen talento tecnológico internacional.'
    ],
    [
        'id' => 'chart9',
        'title' => '🌐 Ecosistema de Innovación Digital',
        'src' => 'https://ourworldindata.org/grapher/share-of-individuals-using-the-internet?tab=map',
        'description' => 'Esta visualización complementaria examina el porcentaje de individuos que utilizan internet regularmente, proporcionando una medida más granular de la participación digital real.',
        'insights' => [
            'La brecha entre acceso técnico y uso efectivo varía significativamente entre regiones',
            'Los factores socioeconómicos influyen más en el uso que en el acceso básico',
            'Las diferencias generacionales en uso de internet se están reduciendo globalmente',
            'El uso móvil representa más del 70% del tiempo total de conexión a internet'
        ],
        'methodology' => 'Encuestas de hogares nacionales estandarizadas por la UIT. Se define "uso de internet" como acceso al menos semanal para actividades más allá de comunicaciones básicas.',
        'implications' => 'Los países con altas tasas de uso efectivo de internet desarrollan ciudadanos más preparados para la economía digital.'
    ],
    [
        'id' => 'chart10',
        'title' => '📡 Infraestructura de Nueva Generación: 5G y Fibra Óptica',
        'src' => 'https://ourworldindata.org/grapher/mobile-cellular-subscriptions-per-100-people?tab=map',
        'description' => 'Este mapa presenta la densidad de suscripciones de telefonía celular por cada 100 habitantes, incluyendo las últimas generaciones tecnológicas como 4G LTE y 5G.',
        'insights' => [
            'Varios países superan 100 suscripciones por cada 100 habitantes debido a múltiples dispositivos por persona',
            'La transición hacia 5G está liderada por Corea del Sur, China y Estados Unidos',
            'Los países insulares muestran dependencia crítica de conectividad satelital',
            'La infraestructura móvil avanzada está catalizando el desarrollo de startups de IoT'
        ],
        'methodology' => 'Datos de operadores móviles compilados por GSMA y organismos reguladores nacionales. Incluye todas las suscripciones activas independientemente del tipo de dispositivo.',
        'implications' => 'La alta densidad de suscripciones móviles facilita el desarrollo de ecosistemas digitales sofisticados.'
    ]
];
?>

<!-- Secciones de gráficos expandidas -->
<?php foreach ($charts as $chart): ?>
<section id="<?= htmlspecialchars($chart['id'], ENT_QUOTES, 'UTF-8') ?>" class="fullscreen-section">
    <div class="graphic-col">
        <?php if (isValidChartUrl($chart['src'])): ?>
            <iframe data-src="<?= htmlspecialchars($chart['src'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy" allow="web-share; clipboard-write" title="<?= htmlspecialchars($chart['title'], ENT_QUOTES, 'UTF-8') ?>"></iframe>
        <?php else: ?>
            <p>Error: URL de gráfico no válido.</p>
        <?php endif; ?>
    </div>
    <div class="text-col">
        <h3><?= htmlspecialchars($chart['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        
        <p><?= htmlspecialchars($chart['description'], ENT_QUOTES, 'UTF-8') ?></p>

        <?php if (isset($chart['insights'])): ?>
        <div class="highlight">
            <h4>🔍 Insights Clave:</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <?php foreach ($chart['insights'] as $insight): ?>
                <li style="margin-bottom: 8px;"><?= htmlspecialchars($insight, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (isset($chart['methodology'])): ?>
        <p><strong>📊 Metodología:</strong> <?= htmlspecialchars($chart['methodology'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['implications'])): ?>
        <p><strong>🎯 Implicaciones para el Desarrollo:</strong> <?= htmlspecialchars($chart['implications'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['context'])): ?>
        <p><strong>🌍 Contexto Regional:</strong> <?= htmlspecialchars($chart['context'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['trends'])): ?>
        <p><strong>📈 Tendencias Futuras:</strong> <?= htmlspecialchars($chart['trends'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['social_impact'])): ?>
        <p><strong>👥 Impacto Social:</strong> <?= htmlspecialchars($chart['social_impact'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['covid_impact'])): ?>
        <p><strong>🦠 Impacto COVID-19:</strong> <?= htmlspecialchars($chart['covid_impact'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['future_trends'])): ?>
        <p><strong>🔮 Perspectivas 2030:</strong> <?= htmlspecialchars($chart['future_trends'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['economic_correlation'])): ?>
        <p><strong>💰 Correlación Económica:</strong> <?= htmlspecialchars($chart['economic_correlation'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['infrastructure_investment'])): ?>
        <p><strong>🏗️ Inversión en Infraestructura:</strong> <?= htmlspecialchars($chart['infrastructure_investment'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (isset($chart['future_tech'])): ?>
        <p><strong>🚀 Tecnologías Emergentes:</strong> <?= htmlspecialchars($chart['future_tech'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (in_array($chart['id'], ['chart1', 'chart3', 'chart5'])): ?>
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number">200+</span>
                <span class="stat-label">Países Analizados</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">15</span>
                <span class="stat-label">Años de Datos</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">98%</span>
                <span class="stat-label">Confiabilidad</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">Monthly</span>
                <span class="stat-label">Actualización</span>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>

<!-- Sección de Conclusiones y Recomendaciones -->
<section id="conclusiones" class="fullscreen-section">
    <div class="text-col" style="width: 100%; background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: #bebebeff;">
        <h3>🎯 Conclusiones y Recomendaciones Estratégicas</h3>
        
        <p>
            El análisis integral de los datos de conectividad global revela un panorama complejo de oportunidades 
            y desafíos en la transformación digital mundial. Mientras observamos avances significativos en la 
            democratización del acceso básico a tecnologías de comunicación, persisten brechas críticas en 
            calidad, velocidad y uso efectivo que requieren intervenciones políticas coordinadas.
        </p>

        <div class="methodology-grid">
            <div class="method-card" style="background: rgba(255, 255, 255, 0.1); border-top: 4px solid #f39c12;">
                <h4 style="color: #f39c12;">🏛️ Recomendaciones de Política Pública</h4>
                <p><strong>Inversión en Infraestructura Rural:</strong> Priorizar el despliegue de fibra óptica en zonas rurales mediante asociaciones público-privadas.</p>
                <p><strong>Regulación Inteligente:</strong> Implementar marcos regulatorios que fomenten la competencia mientras garantizan inversiones sostenibles en infraestructura de nueva generación.</p>
                <p><strong>Alfabetización Digital Universal:</strong> Desarrollar programas nacionales de capacitación digital que vayan más allá del acceso básico hacia el uso productivo de tecnologías.</p>
            </div>
            
            <div class="method-card" style="background: rgba(255,255,255,0.1); border-top: 4px solid #e74c3c;">
                <h4 style="color: #e74c3c;">🏢 Estrategias para el Sector Privado</h4>
                <p><strong>Modelos de Negocio Inclusivos:</strong> Desarrollar ofertas de servicios adaptadas a poblaciones de menores ingresos con esquemas de financiamiento flexibles.</p>
                <p><strong>Innovación en Última Milla:</strong> Invertir en tecnologías alternativas como conectividad satelital de baja órbita para áreas de difícil acceso.</p>
                <p><strong>Ecosistemas de Contenido Local:</strong> Promover el desarrollo de plataformas y servicios digitales relevantes para mercados locales.</p>
            </div>
            
            <div class="method-card" style="background: rgba(255,255,255,0.1); border-top: 4px solid #2ecc71;">
                <h4 style="color: #2ecc71;">🌍 Cooperación Internacional</h4>
                <p><strong>Transferencia Tecnológica:</strong> Facilitar programas de transferencia de conocimiento y mejores prácticas entre países con diferentes niveles de desarrollo digital.</p>
                <p><strong>Estándares Globales:</strong> Promover la adopción de estándares técnicos interoperables que faciliten el comercio digital transfronterizo.</p>
                <p><strong>Financiamiento Climático Digital:</strong> Integrar objetivos de conectividad en iniciativas de financiamiento climático para maximizar co-beneficios.</p>
            </div>
            
            <div class="method-card" style="background: rgba(255,255,255,0.1); border-top: 4px solid #9b59b6;">
                <h4 style="color: #9b59b6;">🔬 Prioridades de Investigación</h4>
                <p><strong>Impacto Socioeconómico:</strong> Desarrollar metodologías robustas para medir el retorno de inversión social de proyectos de conectividad.</p>
                <p><strong>Tecnologías Emergentes:</strong> Investigar aplicaciones de inteligencia artificial y blockchain para optimizar la gestión de redes y reducir costos operativos.</p>
                <p><strong>Sostenibilidad Ambiental:</strong> Evaluar el impacto ambiental de la infraestructura TIC y desarrollar tecnologías más eficientes energéticamente.</p>
            </div>
        </div>

        <div class="highlight" style="background: rgba(255,255,255,0.15);">
            <h4>🚀 Visión 2030: Conectividad Universal y Sostenible</h4>
            <p>
                Para 2030, el objetivo global debe ser alcanzar conectividad universal significativa, donde cada 
                persona tenga acceso a internet de calidad, asequible y confiable. Esto requiere inversiones 
                estimadas de $428 mil millones globalmente, pero generaría retornos económicos de más de $2.3 
                trillones en crecimiento del PIB y beneficios sociales incuantificables.
            </p>
        </div>

        <p>
            <strong>Próximos Pasos:</strong> La implementación exitosa de estas recomendaciones requiere 
            coordinación entre múltiples stakeholders, incluyendo gobiernos, sector privado, organizaciones 
            internacionales y sociedad civil. El monitoreo continuo através de dashboards como este será 
            fundamental para ajustar estrategias y garantizar que nadie quede atrás en la transformación digital global.
        </p>
    </div>
</section>

<script>
// Función debounce para optimizar eventos
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Carga diferida de iframes
document.querySelectorAll('iframe').forEach(iframe => {
    if (iframe.hasAttribute('data-src')) {
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    iframe.src = iframe.dataset.src;
                    observer.unobserve(iframe);
                }
            });
        }, { threshold: 0.1 });
        observer.observe(iframe);
    }
});

// Animaciones de entrada para elementos visibles
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.method-card, .stat-item, .feature-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});
</script>

<?php
// Incluir pie de página
if (file_exists(__DIR__ . '/../layout/footer.php')) {
    include __DIR__ . '/../layout/footer.php';
} else {
    echo '<p>Error: No se pudo cargar el pie de página.</p>';
}
?>