<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-book"></i> Gestión - Cursos</h2>
    
    <!-- Formulario de Curso -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5><i class="fa fa-plus"></i> Agregar/Editar Curso</h5>
        </div>
        <div class="card-body">
            <form id="courseForm">
                <input type="hidden" name="id" id="courseId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Título del Curso</label>
                            <input type="text" class="form-control" name="title" id="courseTitle" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="description" id="courseDescription" rows="4"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Precio</label>
                                    <input type="number" step="0.01" class="form-control" name="price" id="coursePrice">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Categoría</label>
                                    <input type="text" class="form-control" name="category" id="courseCategory">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Instructor</label>
                                    <input type="text" class="form-control" name="instructor" id="courseInstructor">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Duración</label>
                                    <input type="text" class="form-control" name="duration" id="courseDuration" placeholder="Ej: 1.49 Hrs">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Estudiantes</label>
                                    <input type="number" class="form-control" name="students_count" id="courseStudents" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Rating</label>
                                    <input type="number" step="0.1" max="5" class="form-control" name="rating" id="courseRating" value="5">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" class="form-control" name="order_index" id="courseOrder" value="0">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="courseActive" value="1" checked>
                                <label class="form-check-label" for="courseActive">Activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Imagen del Curso</label>
                            <input type="file" class="form-control" id="courseImageFile" accept="image/*">
                            <input type="hidden" name="image_url" id="courseImageUrl">
                            <button type="button" class="btn btn-secondary mt-2" onclick="uploadImage('course', 'courseImageFile', 'courseImageUrl', 'courseImagePreview', 'courses')">
                                <i class="fa fa-upload"></i> Subir Imagen
                            </button>
                            <div id="courseImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar Curso
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de Cursos -->
    <div class="card">
        <div class="card-header">
            <h5>Cursos Existentes</h5>
        </div>
        <div class="card-body">
            <div id="coursesList" class="table-responsive">
                <p class="text-center">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadCourses() {
    $.get('?action=pages/courses&get=courses', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success && res.data.length > 0) {
            let html = '<table class="table table-striped"><thead><tr><th>Imagen</th><th>Título</th><th>Precio</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>';
            
            res.data.forEach(function(course) {
                html += '<tr>';
                html += '<td><img src="../../public/' + (course.image_url || 'img/default.jpg') + '" style="max-width: 80px; height: auto;"></td>';
                html += '<td>' + course.title + '</td>';
                html += '<td>$' + parseFloat(course.price || 0).toFixed(2) + '</td>';
                html += '<td>' + (course.category || '-') + '</td>';
                html += '<td>' + (course.is_active ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>') + '</td>';
                html += '<td><button class="btn btn-sm btn-primary me-1" onclick="editCourse(' + course.id + ')">Editar</button>';
                html += '<button class="btn btn-sm btn-danger" onclick="deleteCourse(' + course.id + ')">Eliminar</button></td>';
                html += '</tr>';
            });
            
            html += '</tbody></table>';
            $('#coursesList').html(html);
        } else {
            $('#coursesList').html('<p class="text-center text-muted">No hay cursos registrados</p>');
        }
    });
}

function editCourse(id) {
    $.get('?action=pages/courses&get=courses', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success) {
            const course = res.data.find(c => c.id == id);
            if (course) {
                $('#courseId').val(course.id);
                $('#courseTitle').val(course.title || '');
                $('#courseDescription').val(course.description || '');
                $('#coursePrice').val(course.price || '');
                $('#courseCategory').val(course.category || '');
                $('#courseInstructor').val(course.instructor || '');
                $('#courseDuration').val(course.duration || '');
                $('#courseStudents').val(course.students_count || 0);
                $('#courseRating').val(course.rating || 5);
                $('#courseOrder').val(course.order_index || 0);
                $('#courseActive').prop('checked', course.is_active == 1);
                $('#courseImageUrl').val(course.image_url || '');
                if (course.image_url) {
                    $('#courseImagePreview').html('<img src="../../public/' + course.image_url + '" class="img-thumbnail" style="max-width: 200px; margin-top: 10px;">');
                }
                $('html, body').animate({ scrollTop: 0 }, 500);
            }
        }
    });
}

function deleteCourse(id) {
    if (confirm('¿Estás seguro de eliminar este curso?')) {
        const formData = new FormData();
        formData.append('delete', 'course');
        formData.append('id', id);
        
        $.ajax({
            url: '?action=pages/courses',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.success) {
                    alert('Curso eliminado');
                    loadCourses();
                }
            }
        });
    }
}

$('#courseForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('save', 'course');
    
    $.ajax({
        url: '?action=pages/courses',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const res = typeof response === 'string' ? JSON.parse(response) : response;
            if (res.success) {
                alert('Curso guardado correctamente');
                loadCourses();
                $('#courseForm')[0].reset();
                $('#courseImagePreview').html('');
            } else {
                alert('Error: ' + res.message);
            }
        }
    });
});

loadCourses();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
