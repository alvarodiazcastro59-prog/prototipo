<?php
// views/layout/nav.php
// Obtener la página actual para resaltar el menú activo
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

function isActive($page, $dir = '') {
    global $current_page, $current_dir;
    if ($dir) {
        return $current_dir === $dir ? 'active' : '';
    }
    return $current_page === $page ? 'active' : '';
}
?>

<nav class="main-nav">
    <div class="nav-container">
        <!-- Logo/Brand -->
        <div class="nav-brand">
            <a href="../home/dashboard.php" class="brand-link">
                <i class="fas fa-chart-line brand-icon"></i>
                <span class="brand-text">Analytics Pro</span>
            </a>
        </div>

        <!-- Mobile menu toggle -->
        <button class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigation Links -->
        <div class="nav-menu" id="navMenu">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="../home/dashboard.php" class="nav-link <?= isActive('dashboard.php', 'home') ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="../data/tables.php" class="nav-link <?= isActive('tables.php', 'data') ?>">
                        <i class="fas fa-database"></i>
                        <span>Datasets</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="../maps/global.php" class="nav-link <?= isActive('global.php', 'maps') ?>">
                        <i class="fas fa-globe-americas"></i>
                        <span>Mapas</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="../charts/comparisons.php" class="nav-link <?= isActive('comparisons.php', 'charts') ?>">
                        <i class="fas fa-chart-bar"></i>
                        <span>Gráficos</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="../regression/predictions.php" class="nav-link <?= isActive('predictions.php', 'regression') ?>">
                        <i class="fas fa-brain"></i>
                        <span>Predicciones</span>
                    </a>
                </li>

            </ul>

            <!-- User Menu -->
            <div class="nav-user">
                <div class="user-dropdown">
                    <button class="user-button" id="userButton">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="user-name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></span>
                        <i class="fas fa-chevron-down user-arrow"></i>
                    </button>
                    
                    <div class="user-menu" id="userMenu">
                        <a href="#" class="user-menu-item">
                            <i class="fas fa-user-cog"></i>
                            Perfil
                        </a>
                        <a href="#" class="user-menu-item">
                            <i class="fas fa-cog"></i>
                            Configuración
                        </a>
                        <div class="user-menu-divider"></div>
                        <a href="../auth/logout.php" class="user-menu-item">
                            <i class="fas fa-sign-out-alt"></i>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
/* Navigation Styles */
.main-nav {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 2px 20px rgba(102, 126, 234, 0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    min-height: 70px;
}

/* Brand */
.nav-brand .brand-link {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
    transition: all 0.2s ease;
}

.nav-brand .brand-link:hover {
    transform: translateY(-1px);
}

.brand-icon {
    font-size: 1.5rem;
}

/* Mobile Toggle */
.nav-toggle {
    display: none;
    flex-direction: column;
    background: none;
    border: none;
    cursor: pointer;
    padding: 5px;
}

.nav-toggle span {
    width: 25px;
    height: 3px;
    background: white;
    margin: 3px 0;
    transition: 0.3s;
    border-radius: 2px;
}

/* Navigation Menu */
.nav-menu {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-list {
    display: flex;
    list-style: none;
    gap: 5px;
    margin: 0;
    padding: 0;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    text-decoration: none;
    color: rgba(255, 255, 255, 0.9);
    border-radius: 8px;
    transition: all 0.2s ease;
    font-weight: 500;
    position: relative;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    transform: translateY(-1px);
}

.nav-link.active {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.nav-link i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

/* User Menu */
.nav-user {
    position: relative;
}

.user-dropdown {
    position: relative;
}

.user-button {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    padding: 8px 12px;
    border-radius: 10px;
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
    backdrop-filter: blur(10px);
}

.user-button:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-name {
    font-weight: 500;
    font-size: 0.9rem;
}

.user-arrow {
    font-size: 0.8rem;
    transition: transform 0.2s ease;
}

.user-dropdown.active .user-arrow {
    transform: rotate(180deg);
}

.user-menu {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(0, 0, 0, 0.05);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.2s ease;
    z-index: 1001;
}

.user-dropdown.active .user-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.2s ease;
    font-weight: 500;
}

.user-menu-item:hover {
    background: #f8fafc;
    color: #2d3748;
}

.user-menu-item:first-child {
    border-radius: 12px 12px 0 0;
}

.user-menu-item:last-child {
    border-radius: 0 0 12px 12px;
}

.user-menu-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 5px 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .nav-toggle {
        display: flex;
    }
    
    .nav-menu {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 70px);
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        gap: 20px;
        padding: 30px 20px;
        transition: left 0.3s ease;
    }
    
    .nav-menu.active {
        left: 0;
    }
    
    .nav-list {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    
    .nav-link {
        width: 100%;
        justify-content: center;
        padding: 15px;
        font-size: 1.1rem;
    }
    
    .nav-user {
        width: 100%;
    }
    
    .user-button {
        width: 100%;
        justify-content: center;
        padding: 15px;
    }
    
    .user-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        margin-top: 10px;
    }
    
    .user-menu-item {
        color: white;
    }
    
    .user-menu-item:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    /* Mobile menu animation */
    .nav-toggle.active span:nth-child(1) {
        transform: rotate(-45deg) translate(-5px, 6px);
    }
    
    .nav-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    
    .nav-toggle.active span:nth-child(3) {
        transform: rotate(45deg) translate(-5px, -6px);
    }
}
</style>

<script>
// Navigation JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
    
    // User dropdown
    const userButton = document.getElementById('userButton');
    const userDropdown = userButton?.closest('.user-dropdown');
    
    if (userButton && userDropdown) {
        userButton.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            userDropdown.classList.remove('active');
        });
    }
    
    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (navMenu.classList.contains('active')) {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    });
});
</script>
