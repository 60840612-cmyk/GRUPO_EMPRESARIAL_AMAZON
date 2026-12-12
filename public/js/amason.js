document.addEventListener('DOMContentLoaded', () => {
    // Auto-cerrar alertas informativas luego de 5 segundos
    document.querySelectorAll('.alert[data-autocerrar="true"]').forEach((alerta) => {
        setTimeout(() => {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alerta).close();
            } else {
                alerta.remove();
            }
        }, 5000);
    });

    // Alternar mostrar/ocultar contraseña
    document.querySelectorAll('[data-alternar-contrasena]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const idObjetivo = boton.getAttribute('data-alternar-contrasena');
            const campo = document.getElementById(idObjetivo);
            if (!campo) return;

            const esContrasena = campo.type === 'password';
            campo.type = esContrasena ? 'text' : 'password';

            const icono = boton.querySelector('i');
            if (icono) {
                icono.classList.toggle('bi-eye', !esContrasena);
                icono.classList.toggle('bi-eye-slash', esContrasena);
            }
        });
    });

    // Confirmación para acciones destructivas o cambios críticos
    document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
        formulario.addEventListener('submit', (evento) => {
            const mensaje = formulario.getAttribute('data-confirmar') || '¿Confirmas realizar esta acción?';
            if (!window.confirm(mensaje)) {
                evento.preventDefault();
            }
        });
    });

    // Selector grupal de permisos por módulo
    document.querySelectorAll('[data-marcar-grupo]').forEach((casillaMaestra) => {
        casillaMaestra.addEventListener('change', () => {
            const grupo = casillaMaestra.getAttribute('data-marcar-grupo');
            document.querySelectorAll(`input[data-grupo-permiso="${grupo}"]`).forEach((casilla) => {
                casilla.checked = casillaMaestra.checked;
            });
        });
    });

    // Filtro rápido en tablas sin recargar página
    document.querySelectorAll('[data-filtro-tabla]').forEach((buscador) => {
        const selectorTabla = buscador.getAttribute('data-filtro-tabla');
        const tabla = document.querySelector(selectorTabla);
        if (!tabla) return;

        buscador.addEventListener('input', () => {
            const textoBuscado = buscador.value.trim().toLowerCase();
            tabla.querySelectorAll('tbody tr[data-buscable]').forEach((fila) => {
                const contenido = fila.textContent.toLowerCase();
                fila.style.display = contenido.includes(textoBuscado) ? '' : 'none';
            });
        });
    });
});
