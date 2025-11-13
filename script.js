document.addEventListener('DOMContentLoaded', function() {
    
    // --- Referencias a los elementos del DOM ---
    const form = document.getElementById('formulario-producto');
    const tablaProductos = document.getElementById('tabla-productos');
    const btnGuardar = document.getElementById('btn-guardar');
    const btnCancelar = document.getElementById('btn-cancelar');
    const inputAccion = document.getElementById('accion');
    const inputId = document.getElementById('producto-id');
    const formTitle = document.getElementById('form-title');

    listarProductos();

    form.addEventListener('submit', function(e) {
        e.preventDefault(); 
        const formData = new FormData(form);

        fetch('registrar.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const titulo = (data.accion === 'Guardar') ? '¡Registrado!' : '¡Actualizado!';
                Swal.fire({ icon: 'success', title: titulo, text: data.message, timer: 1500, showConfirmButton: false, background: '#343a40', color: '#f8f9fa' });
                form.reset();
                restablecerFormulario();
                listarProductos();
            } else {
                Swal.fire({ icon: 'error', title: 'Error de Validación', text: data.message + (data.errors ? `\n- ${Object.values(data.errors).join('\n- ')}` : ''), background: '#343a40', color: '#f8f9fa' });
            }
        })
        .catch(error => console.error('Error en la petición Fetch:', error));
    });

    function listarProductos() {
        const formData = new FormData();
        formData.append('accion', 'Listar');

        fetch('registrar.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            tablaProductos.innerHTML = '';
            if (data.success && data.data.length > 0) {
                data.data.forEach(p => {
                    const row = document.createElement('tr');
                    // --- HTML ACTUALIZADO CON BOTÓN DE ELIMINAR ---
                    row.innerHTML = `
                        <td>${p.codigo}</td>
                        <td>${p.producto}</td>
                        <td>$${parseFloat(p.precio).toFixed(2)}</td>
                        <td>${p.cantidad}</td>
                        <td>
                            <button class="btn btn-sm btn-info btn-editar" data-id="${p.id}" data-codigo="${p.codigo}" data-producto="${p.producto}" data-precio="${p.precio}" data-cantidad="${p.cantidad}">Editar</button>
                            <button class="btn btn-sm btn-danger btn-eliminar" data-id="${p.id}">Eliminar</button>
                        </td>
                    `;
                    tablaProductos.appendChild(row);
                });
            } else {
                tablaProductos.innerHTML = '<tr><td colspan="5" class="text-center">No hay productos en el inventario.</td></tr>';
            }
        });
    }

    // --- Delegación de Eventos para Editar y Eliminar ---
    tablaProductos.addEventListener('click', function(e) {
        // Lógica para el botón EDITAR
        if (e.target.classList.contains('btn-editar')) {
            const btn = e.target;
            inputId.value = btn.dataset.id;
            document.getElementById('codigo').value = btn.dataset.codigo;
            document.getElementById('producto').value = btn.dataset.producto;
            document.getElementById('precio').value = btn.dataset.precio;
            document.getElementById('cantidad').value = btn.dataset.cantidad;
            
            inputAccion.value = 'Modificar';
            formTitle.textContent = 'Editar Producto';
            btnGuardar.textContent = 'Actualizar Cambios';
            btnGuardar.classList.replace('btn-success', 'btn-primary');
            btnCancelar.style.display = 'inline-block';
            window.scrollTo(0, 0);
        }

        // --- LÓGICA NUEVA PARA EL BOTÓN ELIMINAR ---
        if (e.target.classList.contains('btn-eliminar')) {
            const id = e.target.dataset.id;
            
            // Confirmación antes de eliminar
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, ¡elimínalo!',
                cancelButtonText: 'Cancelar',
                background: '#343a40',
                color: '#f8f9fa'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('accion', 'Eliminar');
                    formData.append('id', id);

                    fetch('registrar.php', { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({ title: '¡Eliminado!', text: data.message, icon: 'success', background: '#343a40', color: '#f8f9fa' });
                            listarProductos(); // Recargar la tabla
                        } else {
                            Swal.fire({ title: 'Error', text: data.message, icon: 'error', background: '#343a40', color: '#f8f9fa' });
                        }
                    });
                }
            });
        }
    });

    btnCancelar.addEventListener('click', function() {
        restablecerFormulario();
    });

    function restablecerFormulario() {
        form.reset();
        inputAccion.value = 'Guardar';
        inputId.value = '';
        formTitle.textContent = 'Añadir Nuevo Producto';
        btnGuardar.textContent = 'Guardar Producto';
        btnGuardar.classList.replace('btn-primary', 'btn-success');
        btnCancelar.style.display = 'none';
    }
});