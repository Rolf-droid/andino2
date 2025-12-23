<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-comments"></i> Gestión - Testimonios</h2>
    
    <!-- Formulario de Testimonio -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5><i class="fa fa-plus"></i> Agregar/Editar Testimonio</h5>
        </div>
        <div class="card-body">
            <form id="testimonialForm">
                <input type="hidden" name="id" id="testimonialId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Cliente</label>
                            <input type="text" class="form-control" name="client_name" id="testimonialClientName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profesión</label>
                            <input type="text" class="form-control" name="profession" id="testimonialProfession">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Testimonio</label>
                            <textarea class="form-control" name="testimonial" id="testimonialText" rows="4" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Rating (1-5)</label>
                                    <input type="number" min="1" max="5" class="form-control" name="rating" id="testimonialRating" value="5">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Orden</label>
                                    <input type="number" class="form-control" name="order_index" id="testimonialOrder" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="testimonialActive" value="1" checked>
                                <label class="form-check-label" for="testimonialActive">Activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Foto del Cliente</label>
                            <input type="file" class="form-control" id="testimonialImageFile" accept="image/*">
                            <input type="hidden" name="image_url" id="testimonialImageUrl">
                            <button type="button" class="btn btn-secondary mt-2" onclick="uploadImage('testimonial', 'testimonialImageFile', 'testimonialImageUrl', 'testimonialImagePreview', 'testimonials')">
                                <i class="fa fa-upload"></i> Subir Imagen
                            </button>
                            <div id="testimonialImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar Testimonio
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de Testimonios -->
    <div class="card">
        <div class="card-header">
            <h5>Testimonios Existentes</h5>
        </div>
        <div class="card-body">
            <div id="testimonialsList" class="table-responsive">
                <p class="text-center">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadTestimonials() {
    $.get('?action=pages/testimonials&get=testimonials', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success && res.data.length > 0) {
            let html = '<table class="table table-striped"><thead><tr><th>Foto</th><th>Cliente</th><th>Profesión</th><th>Rating</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>';
            
            res.data.forEach(function(testimonial) {
                html += '<tr>';
                html += '<td><img src="../../public/' + (testimonial.image_url || 'img/default.jpg') + '" style="max-width: 60px; height: 60px; border-radius: 50%; object-fit: cover;"></td>';
                html += '<td>' + testimonial.client_name + '</td>';
                html += '<td>' + (testimonial.profession || '-') + '</td>';
                html += '<td>';
                for (let i = 0; i < testimonial.rating; i++) {
                    html += '<i class="fa fa-star text-warning"></i>';
                }
                html += '</td>';
                html += '<td>' + (testimonial.is_active ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>') + '</td>';
                html += '<td><button class="btn btn-sm btn-primary me-1" onclick="editTestimonial(' + testimonial.id + ')">Editar</button>';
                html += '<button class="btn btn-sm btn-danger" onclick="deleteTestimonial(' + testimonial.id + ')">Eliminar</button></td>';
                html += '</tr>';
            });
            
            html += '</tbody></table>';
            $('#testimonialsList').html(html);
        } else {
            $('#testimonialsList').html('<p class="text-center text-muted">No hay testimonios registrados</p>');
        }
    });
}

function editTestimonial(id) {
    $.get('?action=pages/testimonials&get=testimonials', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success) {
            const testimonial = res.data.find(t => t.id == id);
            if (testimonial) {
                $('#testimonialId').val(testimonial.id);
                $('#testimonialClientName').val(testimonial.client_name || '');
                $('#testimonialProfession').val(testimonial.profession || '');
                $('#testimonialText').val(testimonial.testimonial || '');
                $('#testimonialRating').val(testimonial.rating || 5);
                $('#testimonialOrder').val(testimonial.order_index || 0);
                $('#testimonialActive').prop('checked', testimonial.is_active == 1);
                $('#testimonialImageUrl').val(testimonial.image_url || '');
                if (testimonial.image_url) {
                    $('#testimonialImagePreview').html('<img src="../../public/' + testimonial.image_url + '" class="img-thumbnail" style="max-width: 200px; margin-top: 10px;">');
                }
                $('html, body').animate({ scrollTop: 0 }, 500);
            }
        }
    });
}

function deleteTestimonial(id) {
    if (confirm('¿Estás seguro de eliminar este testimonio?')) {
        const formData = new FormData();
        formData.append('delete', 'testimonial');
        formData.append('id', id);
        
        $.ajax({
            url: '?action=pages/testimonials',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.success) {
                    alert('Testimonio eliminado');
                    loadTestimonials();
                }
            }
        });
    }
}

$('#testimonialForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('save', 'testimonial');
    
    $.ajax({
        url: '?action=pages/testimonials',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const res = typeof response === 'string' ? JSON.parse(response) : response;
            if (res.success) {
                alert('Testimonio guardado correctamente');
                loadTestimonials();
                $('#testimonialForm')[0].reset();
                $('#testimonialImagePreview').html('');
            } else {
                alert('Error: ' + res.message);
            }
        }
    });
});

loadTestimonials();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
