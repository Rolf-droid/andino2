<div class="sidebar">
    <div class="p-3 text-white" style="background: #06BBCC;">
        <h4><i class="fa fa-book"></i> Admin Panel</h4>
        <small><?php echo $_SESSION['admin_username'] ?? 'Usuario'; ?></small>
    </div>
    <a href="?action=dashboard" class="<?php echo (($currentPage ?? '') === 'dashboard') ? 'active' : ''; ?>">
        <i class="fa fa-home"></i> Dashboard
    </a>
    <a href="?action=pages/home" class="<?php echo (($currentPage ?? '') === 'home') ? 'active' : ''; ?>">
        <i class="fa fa-home"></i> Página Inicio
    </a>
    <a href="?action=pages/about" class="<?php echo (($currentPage ?? '') === 'about') ? 'active' : ''; ?>">
        <i class="fa fa-info-circle"></i> Acerca de
    </a>
    <a href="?action=pages/courses" class="<?php echo (($currentPage ?? '') === 'courses') ? 'active' : ''; ?>">
        <i class="fa fa-book"></i> Cursos
    </a>
    <a href="?action=pages/team" class="<?php echo (($currentPage ?? '') === 'team') ? 'active' : ''; ?>">
        <i class="fa fa-users"></i> Equipo
    </a>
    <a href="?action=pages/testimonials" class="<?php echo (($currentPage ?? '') === 'testimonials') ? 'active' : ''; ?>">
        <i class="fa fa-comments"></i> Testimonios
    </a>
    <a href="../../index.html" target="_blank">
        <i class="fa fa-eye"></i> Ver Sitio
    </a>
    <a href="?action=logout" style="color: #ff6b6b;">
        <i class="fa fa-sign-out-alt"></i> Salir
    </a>
</div>
