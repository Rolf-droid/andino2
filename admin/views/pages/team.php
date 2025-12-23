<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>
<div class="main-content">
    <h2 class="mb-4"><i class="fa fa-users"></i> Gestión - Equipo</h2>
    
    <!-- Formulario de Miembro -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5><i class="fa fa-plus"></i> Agregar/Editar Miembro</h5>
        </div>
        <div class="card-body">
            <form id="memberForm">
                <input type="hidden" name="id" id="memberId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="name" id="memberName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Designación/Cargo</label>
                            <input type="text" class="form-control" name="designation" id="memberDesignation">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Facebook</label>
                                    <input type="text" class="form-control" name="facebook" id="memberFacebook">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Twitter</label>
                                    <input type="text" class="form-control" name="twitter" id="memberTwitter">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Instagram</label>
                                    <input type="text" class="form-control" name="instagram" id="memberInstagram">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Orden</label>
                            <input type="number" class="form-control" name="order_index" id="memberOrder" value="0">
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="memberActive" value="1" checked>
                                <label class="form-check-label" for="memberActive">Activo</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" id="memberImageFile" accept="image/*">
                            <input type="hidden" name="image_url" id="memberImageUrl">
                            <button type="button" class="btn btn-secondary mt-2" onclick="uploadImage('member', 'memberImageFile', 'memberImageUrl', 'memberImagePreview', 'team')">
                                <i class="fa fa-upload"></i> Subir Imagen
                            </button>
                            <div id="memberImagePreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar Miembro
                </button>
            </form>
        </div>
    </div>
    
    <!-- Lista de Miembros -->
    <div class="card">
        <div class="card-header">
            <h5>Miembros del Equipo</h5>
        </div>
        <div class="card-body">
            <div id="membersList" class="table-responsive">
                <p class="text-center">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadMembers() {
    $.get('?action=pages/team&get=members', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success && res.data.length > 0) {
            let html = '<div class="row">';
            
            res.data.forEach(function(member) {
                html += '<div class="col-md-3 mb-3">';
                html += '<div class="card">';
                html += '<img src="../../public/' + (member.image_url || 'img/default.jpg') + '" class="card-img-top" style="height: 200px; object-fit: cover;">';
                html += '<div class="card-body">';
                html += '<h6>' + member.name + '</h6>';
                html += '<p class="text-muted small">' + (member.designation || '') + '</p>';
                html += '<button class="btn btn-sm btn-primary me-1" onclick="editMember(' + member.id + ')">Editar</button>';
                html += '<button class="btn btn-sm btn-danger" onclick="deleteMember(' + member.id + ')">Eliminar</button>';
                html += '</div></div></div>';
            });
            
            html += '</div>';
            $('#membersList').html(html);
        } else {
            $('#membersList').html('<p class="text-center text-muted">No hay miembros registrados</p>');
        }
    });
}

function editMember(id) {
    $.get('?action=pages/team&get=members', function(response) {
        const res = typeof response === 'string' ? JSON.parse(response) : response;
        if (res.success) {
            const member = res.data.find(m => m.id == id);
            if (member) {
                $('#memberId').val(member.id);
                $('#memberName').val(member.name || '');
                $('#memberDesignation').val(member.designation || '');
                $('#memberFacebook').val(member.facebook || '');
                $('#memberTwitter').val(member.twitter || '');
                $('#memberInstagram').val(member.instagram || '');
                $('#memberOrder').val(member.order_index || 0);
                $('#memberActive').prop('checked', member.is_active == 1);
                $('#memberImageUrl').val(member.image_url || '');
                if (member.image_url) {
                    $('#memberImagePreview').html('<img src="../../public/' + member.image_url + '" class="img-thumbnail" style="max-width: 200px; margin-top: 10px;">');
                }
                $('html, body').animate({ scrollTop: 0 }, 500);
            }
        }
    });
}

function deleteMember(id) {
    if (confirm('¿Estás seguro de eliminar este miembro?')) {
        const formData = new FormData();
        formData.append('delete', 'member');
        formData.append('id', id);
        
        $.ajax({
            url: '?action=pages/team',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.success) {
                    alert('Miembro eliminado');
                    loadMembers();
                }
            }
        });
    }
}

$('#memberForm').on('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('save', 'member');
    
    $.ajax({
        url: '?action=pages/team',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            const res = typeof response === 'string' ? JSON.parse(response) : response;
            if (res.success) {
                alert('Miembro guardado correctamente');
                loadMembers();
                $('#memberForm')[0].reset();
                $('#memberImagePreview').html('');
            } else {
                alert('Error: ' + res.message);
            }
        }
    });
});

loadMembers();
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
