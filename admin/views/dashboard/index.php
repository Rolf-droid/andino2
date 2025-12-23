<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-tachometer-alt"></i> Dashboard</h2>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bienvenido, <?php echo $_SESSION['admin_username'] ?? 'Administrador'; ?></h5>
                    <p class="card-text">Selecciona una página del menú lateral para gestionar su contenido.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-home fa-3x text-primary mb-3"></i>
                    <h5>Página Inicio</h5>
                    <a href="?action=pages/home" class="btn btn-primary btn-sm">Gestionar</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-book fa-3x text-primary mb-3"></i>
                    <h5>Cursos</h5>
                    <a href="?action=pages/courses" class="btn btn-primary btn-sm">Gestionar</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-users fa-3x text-primary mb-3"></i>
                    <h5>Equipo</h5>
                    <a href="?action=pages/team" class="btn btn-primary btn-sm">Gestionar</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fa fa-comments fa-3x text-primary mb-3"></i>
                    <h5>Testimonios</h5>
                    <a href="?action=pages/testimonials" class="btn btn-primary btn-sm">Gestionar</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
