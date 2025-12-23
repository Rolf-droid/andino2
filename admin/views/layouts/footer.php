    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función global para subir imágenes
        function uploadImage(section, inputId, urlInputId, previewId, page = 'home') {
            const fileInput = document.getElementById(inputId);
            if (!fileInput.files[0]) {
                alert('Selecciona una imagen');
                return;
            }
            
            const formData = new FormData();
            formData.append('image', fileInput.files[0]);
            formData.append('page', page);
            formData.append('section', section);
            formData.append('upload', '1');
            
            $.ajax({
                url: window.location.href,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    const res = typeof response === 'string' ? JSON.parse(response) : response;
                    if (res.success) {
                        if (urlInputId) {
                            $('#' + urlInputId).val(res.url);
                        }
                        if (previewId) {
                            $('#' + previewId).html(
                                '<img src="../../public/' + res.url + '" class="img-thumbnail" style="max-width: 200px; margin-top: 10px;">'
                            );
                        }
                        alert('Imagen subida correctamente');
                    } else {
                        alert('Error: ' + res.message);
                    }
                },
                error: function() {
                    alert('Error al subir la imagen');
                }
            });
        }
    </script>
</body>
</html>
