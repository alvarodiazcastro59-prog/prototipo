</main>
        
        <footer class="main-footer">
            <div class="footer-container">
                <div class="footer-content">
                    <!-- Company Info -->
                    <div class="footer-section">
                        <div class="footer-brand">
                            <i class="fas fa-chart-line"></i>
                            <span>Analytics Pro</span>
                        </div>
                        <p class="footer-description">
                            Plataforma avanzada de análisis de datos y predicciones con tecnología de machine learning.
                        </p>
                        <div class="footer-social">
                            <a href="#" class="social-link" title="LinkedIn">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="social-link" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link" title="GitHub">
                                <i class="fab fa-github"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="footer-section">
                        <h4 class="footer-title">Enlaces Rápidos</h4>
                        <ul class="footer-links">
                            <li><a href="../home/dashboard.php">Dashboard</a></li>
                            <li><a href="../data/tables.php">Datasets</a></li>
                            <li><a href="../maps/global.php">Mapas Globales</a></li>
                            <li><a href="../charts/comparisons.php">Análisis</a></li>
                        </ul>
                    </div>
                    
                    <!-- Tools -->
                    <div class="footer-section">
                        <h4 class="footer-title">Herramientas</h4>
                        <ul class="footer-links">
                            <li><a href="../regression/predictions.php">Predicciones</a></li>
                            <li><a href="#">API Documentation</a></li>
                            <li><a href="#">Exportar Datos</a></li>
                            <li><a href="#">Configuración</a></li>
                        </ul>
                    </div>
                    
                    <!-- Support -->
                    <div class="footer-section">
                        <h4 class="footer-title">Soporte</h4>
                        <ul class="footer-links">
                            <li><a href="#">Centro de Ayuda</a></li>
                            <li><a href="#">Contacto</a></li>
                            <li><a href="#">Reportar Bug</a></li>
                            <li><a href="#">Términos de Uso</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="footer-bottom-content">
                        <div class="footer-copyright">
                            <p>&copy; <?= date('Y') ?> Analytics Pro. Todos los derechos reservados.</p>
                        </div>
                        <div class="footer-info">
                            <span class="footer-version">v2.1.0</span>
                            <span class="footer-divider">|</span>
                            <span class="footer-status">
                                <i class="fas fa-circle status-online"></i>
                                Todos los sistemas operativos
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" title="Volver arriba">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <style>
    /* Footer Styles */
    .main-footer {
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
        color: white;
        margin-top: 60px;
    }
    
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 40px;
        padding: 50px 0 30px 0;
    }
    
    .footer-section {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .footer-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .footer-brand i {
        color: #667eea;
    }
    
    .footer-description {
        color: #a0aec0;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    
    .footer-social {
        display: flex;
        gap: 12px;
    }
    
    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: rgba(102, 126, 234, 0.1);
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 50%;
        color: #667eea;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-link:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }
    
    .footer-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .footer-links {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .footer-links a {
        color: #a0aec0;
        text-decoration: none;
        transition: all 0.2s ease;
        position: relative;
        padding-left: 0;
    }
    
    .footer-links a:hover {
        color: #667eea;
        padding-left: 10px;
    }
    
    .footer-links a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 0;
        height: 2px;
        background: #667eea;
        transition: width 0.2s ease;
    }
    
    .footer-links a:hover::before {
        width: 6px;
    }
    
    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(160, 174, 192, 0.2);
        padding: 25px 0;
    }
    
    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .footer-copyright {
        color: #a0aec0;
        font-size: 0.9rem;
    }
    
    .footer-info {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.9rem;
        color: #a0aec0;
    }
    
    .footer-version {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 500;
        font-size: 0.8rem;
    }
    
    .footer-divider {
        color: rgba(160, 174, 192, 0.5);
    }
    
    .footer-status {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .status-online {
        color: #38a169;
        font-size: 0.6rem;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .back-to-top:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 30px;
            padding: 40px 0 20px 0;
            text-align: center;
        }
        
        .footer-bottom-content {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .footer-info {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .back-to-top {
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
        }
    }
    
    @media (max-width: 480px) {
        .footer-container {
            padding: 0 15px;
        }
        
        .footer-content {
            padding: 30px 0 15px 0;
        }
        
        .footer-social {
            justify-content: center;
        }
    }
    </style>
    
    <script>
    // Footer JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Back to top functionality
        const backToTopButton = document.getElementById('backToTop');
        
        if (backToTopButton) {
            // Show/hide button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
                }
            });
            
            // Smooth scroll to top
            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // Add smooth scrolling to all footer links
        const footerLinks = document.querySelectorAll('.footer-links a[href^="#"]');
        footerLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Footer animations on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        const footerSections = document.querySelectorAll('.footer-section');
        footerSections.forEach((section, index) => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            section.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            observer.observe(section);
        });
    });
    </script>
    
    <!-- Additional JavaScript files -->
    <?php if (isset($additional_js)): ?>
        <?= $additional_js ?>
    <?php endif; ?>
    
</body>
</html>