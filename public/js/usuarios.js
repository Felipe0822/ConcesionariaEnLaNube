document.addEventListener('DOMContentLoaded', function() {
    const botonesEliminar = document.querySelectorAll('.eliminar-usuario');

    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            if (confirm('¿Seguro que quieres eliminar este usuario?')) {
                fetch(`controllers/usuariosController.php?action=eliminar&id=${id}`)
                    .then(response => response.text())
                    .then(data => {
                        alert(data);
                        location.reload();
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    });
});
