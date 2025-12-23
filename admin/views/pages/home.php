<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-home"></i> Gestión - Página Inicio</h2>
    
    <!-- Gestión de Carousel -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5><i class="fa fa-images"></i> Carousel Principal</h5>
        </div>
        <div class="card-body">
            <form id="carouselForm">
                <input type="hidden" name="id" id="carouselId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" class="form-control" name="title" id="carouselTitle" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subtítulo</label>
                            <input type="text" class="form-control" name="subtitle" id="carouselSubtitle">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="description" id="carouselDescription" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Botón 1 - Texto</label>
                                    <input type="text" class="form-control" name="button1_text" id="carouselButton1Text">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Botón 1 - Link</label>
                                    <input type="text" class="form-control" name="button1_link" id="carouselButton1Link">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Botón 2 - Texto</label>
                                    <input type="text" class="form-control" name="button2_text" id="carouselButton2Text">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Botón 2 - Link</label>
                                    <input type="text" class="form-control" name="button2_link" id="carouselButton2Link">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" class="form-control" name="order_index" id="carouselOrder" value="0">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="carouselActive" value="1" checked>
                                <label class="form-check-label" for="carouselActive">Activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <input type="file" class="form-control" id="carouselImageFile" accept="image/*">
                            <input type="hidden" name="image_url" id="carouselImageUrl">
                            <button type="button" class="btn btn-secondary mt-2" onclick="uploadImage('carousel', 'carouselImageFile', 'carouselImageUrl', 'carouselImagePreview', 'home')">
                                <i class="fa fa-upload"></i> Subir Imagen
                            </button>
                            <div id="carouselImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar Slide
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de Slides -->
    <div class="card">
        <div class="card-header">
            <h5>Slides Existentes</h5>
        </div>
        <div class="card-body">
            <div id="carouselList" class="table-responsive">
                <p class="text-center">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Cargar slides existentes
function loadCarouselSlides() {
    $.get('?action=pages/home&get=carousel', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success && res.data.length > 0) {
            let html = '<table class="table table-striped"><thead><tr><th>Imagen</th><th>Título</th><th>Orden</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>';
            
            res.data.forEach(function(slide) {
                html += '<tr>';
                html += '<td><img src="../../public/' + (slide.image_url || 'img/default.jpg') + '" style="max-width: 100px; height: auto;"></td>';
                html += '<td>' + (slide.title || 'Sin título') + '</td>';
                html += '<td>' + slide.order_index + '</td>';
                html += '<td>' + (slide.is_active ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>') + '</td>';
                html += '<td><button class="btn btn-sm btn-primary" onclick="editSlide(' + slide.id + ')">Editar</button></td>';
                html += '</tr>';
            });
            
            html += '</tbody></table>';
            $('#carouselList').html(html);
        } else {
            $('#carouselList').html('<p class="text-center text-muted">No hay slides registrados</p>');
        }
    });
}

function editSlide(id) {
    $.get('?action=pages/home&get=carousel', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success) {
            const slide = res.data.find(s => s.id == id);
            if (slide) {
                $('#carouselId').val(slide.id);
                $('#carouselTitle').val(slide.title || '');
                $('#carouselSubtitle').val(slide.subtitle || '');
                $('#carouselDescription').val(slide.description || '');
                $('#carouselButton1Text').val(slide.button1_text || '');
                $('#carouselButton1Link').val(slide.button1_link || '');
                $('#carouselButton2Text').val(slide.button2_text || '');
                $('#carouselButton2Link').val(slide.button2_link || '');
                $('#carouselOrder').val(slide.order_index || 0);
                $('#carouselActive').prop('checked', slide.is_active == 1);
                $('#carouselImageUrl').val(slide.image_url || '');
                if (slide.image_url) {
                    $('#carouselImagePreview').html('<img src="../../public/' + slide.image_url + '" class="img-thumbnail" style="max-width: 200px; margin-top: 10px;">');
                }
                $('html, body').animate({ scrollTop: 0 }, 500);
            }
        }
    });
}

$('#carouselForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('save', 'carousel');
    
    $.ajax({
        url: '?action=pages/home',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const res = typeof response === 'string' ? JSON.parse(response) : response;
            if (res.success) {
                alert('Slide guardado correctamente');
                loadCarouselSlides();
                $('#carouselForm')[0].reset();
                $('#carouselImagePreview').html('');
            } else {
                alert('Error: ' + res.message);
            }
        }
    });
});

loadCarouselSlides();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
