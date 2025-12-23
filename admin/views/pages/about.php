<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-info-circle"></i> Gestión - Acerca de</h2>
    
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5>Contenido de la Página</h5>
        </div>
        <div class="card-body">
            <form id="aboutForm">
                <input type="hidden" name="page_name" value="about">
                <input type="hidden" name="section_name" value="main">
                <input type="hidden" name="save" value="section">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" class="form-control" name="content" id="aboutTitle" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="description" id="aboutDescription" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <input type="file" class="form-control" id="aboutImageFile" accept="image/*">
                            <input type="hidden" name="image_url" id="aboutImageUrl">
                            <button type="button" class="btn btn-secondary mt-2" onclick="uploadImage('about', 'aboutImageFile', 'aboutImageUrl', 'aboutImagePreview', 'about')">
                                <i class="fa fa-upload"></i> Subir Imagen
                            </button>
                            <div id="aboutImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#aboutForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    $.ajax({
        url: '?action=pages/about',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const res = typeof response === 'string' ? JSON.parse(response) : response;
            if (res.success) {
                alert('Contenido guardado correctamente');
            } else {
                alert('Error: ' + res.message);
            }
        }
    });
});
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
