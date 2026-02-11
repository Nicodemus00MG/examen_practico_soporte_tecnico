/**
 * Script de Validación y Manipulación del DOM
 * Sistema de Gestión de Solicitudes de Soporte
 * Autor: Nicolás Piedra
 */

// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // Obtener elementos del formulario
    const form = document.getElementById('formSolicitud');
    const nombreInput = document.getElementById('nombre');
    const correoInput = document.getElementById('correo');
    const tipoProblemaSelect = document.getElementById('tipo_problema');
    const descripcionTextarea = document.getElementById('descripcion');
    const btnEnviar = document.getElementById('btnEnviar');
    const btnLimpiar = document.getElementById('btnLimpiar');
    
    // Obtener elementos de error
    const errorNombre = document.getElementById('errorNombre');
    const errorCorreo = document.getElementById('errorCorreo');
    const errorTipo = document.getElementById('errorTipo');
    const errorPrioridad = document.getElementById('errorPrioridad');
    const errorDescripcion = document.getElementById('errorDescripcion');
    
    // Contador de caracteres
    const contadorCaracteres = document.getElementById('contadorCaracteres');
    
    /**
     * MANIPULACIÓN DEL DOM - Contador de caracteres en tiempo real
     */
    descripcionTextarea.addEventListener('input', function() {
        const longitud = this.value.length;
        
        // Modificación de estilos de forma dinámica
        if (longitud < 10) {
            contadorCaracteres.style.color = '#ef4444';
            contadorCaracteres.style.fontWeight = 'bold';
        } else {
            contadorCaracteres.style.color = '#10b981';
            contadorCaracteres.style.fontWeight = 'normal';
        }
        
        // Inserción dinámica de contenido
        contadorCaracteres.textContent = longitud + ' caracteres';
    });
    
    /**
     * VALIDACIÓN - Nombre del solicitante
     */
    nombreInput.addEventListener('blur', function() {
        validarNombre();
    });
    
    function validarNombre() {
        const valor = nombreInput.value.trim();
        
        if (valor === '') {
            // Inserción dinámica de mensaje de error
            errorNombre.textContent = 'El nombre es obligatorio';
            nombreInput.classList.add('error');
            // Modificación de estilos
            errorNombre.style.display = 'block';
            return false;
        } else if (valor.length < 3) {
            errorNombre.textContent = 'El nombre debe tener al menos 3 caracteres';
            nombreInput.classList.add('error');
            errorNombre.style.display = 'block';
            return false;
        } else {
            // Eliminación dinámica de contenido
            errorNombre.textContent = '';
            nombreInput.classList.remove('error');
            errorNombre.style.display = 'none';
            return true;
        }
    }
    
    /**
     * VALIDACIÓN - Correo electrónico
     */
    correoInput.addEventListener('blur', function() {
        validarCorreo();
    });
    
    function validarCorreo() {
        const valor = correoInput.value.trim();
        
        // Expresión regular para validar correo
        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (valor === '') {
            errorCorreo.textContent = 'El correo electrónico es obligatorio';
            correoInput.classList.add('error');
            errorCorreo.style.display = 'block';
            return false;
        } else if (!regexCorreo.test(valor)) {
            errorCorreo.textContent = 'Por favor, ingrese un correo electrónico válido';
            correoInput.classList.add('error');
            errorCorreo.style.display = 'block';
            return false;
        } else {
            errorCorreo.textContent = '';
            correoInput.classList.remove('error');
            errorCorreo.style.display = 'none';
            return true;
        }
    }
    
    /**
     * VALIDACIÓN - Tipo de problema
     */
    tipoProblemaSelect.addEventListener('change', function() {
        validarTipoProblema();
    });
    
    function validarTipoProblema() {
        if (tipoProblemaSelect.value === '') {
            errorTipo.textContent = 'Debe seleccionar un tipo de problema';
            tipoProblemaSelect.classList.add('error');
            errorTipo.style.display = 'block';
            return false;
        } else {
            errorTipo.textContent = '';
            tipoProblemaSelect.classList.remove('error');
            errorTipo.style.display = 'none';
            return true;
        }
    }
    
    /**
     * VALIDACIÓN - Prioridad (radio buttons)
     */
    function validarPrioridad() {
        const prioridadSeleccionada = document.querySelector('input[name="prioridad"]:checked');
        
        if (!prioridadSeleccionada) {
            errorPrioridad.textContent = 'Debe seleccionar una prioridad';
            errorPrioridad.style.display = 'block';
            return false;
        } else {
            errorPrioridad.textContent = '';
            errorPrioridad.style.display = 'none';
            return true;
        }
    }
    
    /**
     * VALIDACIÓN - Descripción del problema
     */
    descripcionTextarea.addEventListener('blur', function() {
        validarDescripcion();
    });
    
    function validarDescripcion() {
        const valor = descripcionTextarea.value.trim();
        
        if (valor === '') {
            errorDescripcion.textContent = 'La descripción del problema es obligatoria';
            descripcionTextarea.classList.add('error');
            errorDescripcion.style.display = 'block';
            return false;
        } else if (valor.length < 10) {
            errorDescripcion.textContent = 'La descripción debe tener al menos 10 caracteres';
            descripcionTextarea.classList.add('error');
            errorDescripcion.style.display = 'block';
            return false;
        } else {
            errorDescripcion.textContent = '';
            descripcionTextarea.classList.remove('error');
            errorDescripcion.style.display = 'none';
            return true;
        }
    }
    
    /**
     * VALIDACIÓN COMPLETA DEL FORMULARIO - Al enviar
     */
    form.addEventListener('submit', function(event) {
        // Prevenir envío por defecto
        event.preventDefault();
        
        // Ejecutar todas las validaciones
        const nombreValido = validarNombre();
        const correoValido = validarCorreo();
        const tipoValido = validarTipoProblema();
        const prioridadValida = validarPrioridad();
        const descripcionValida = validarDescripcion();
        
        // Verificar si todo es válido
        if (nombreValido && correoValido && tipoValido && prioridadValida && descripcionValida) {
            // Mostrar mensaje de confirmación dinámico
            mostrarMensajeConfirmacion();
            
            // Enviar formulario después de 1 segundo
            setTimeout(function() {
                form.submit();
            }, 1000);
        } else {
            // Crear y mostrar mensaje de error general
            mostrarMensajeErrorGeneral();
            
            // Scroll al primer error
            scrollAPrimerError();
        }
    });
    
    /**
     * MANIPULACIÓN DEL DOM - Mostrar mensaje de confirmación
     */
    function mostrarMensajeConfirmacion() {
        // Crear elemento de mensaje
        const mensajeDiv = document.createElement('div');
        mensajeDiv.className = 'alert alert-success';
        mensajeDiv.style.position = 'fixed';
        mensajeDiv.style.top = '20px';
        mensajeDiv.style.right = '20px';
        mensajeDiv.style.zIndex = '1000';
        mensajeDiv.style.minWidth = '300px';
        mensajeDiv.innerHTML = '<h3>✓ Validación Exitosa</h3><p>Enviando solicitud...</p>';
        
        // Insertar en el DOM
        document.body.appendChild(mensajeDiv);
        
        // Animar entrada
        mensajeDiv.style.animation = 'slideInRight 0.5s ease';
        
        // Modificar estilo del botón
        btnEnviar.style.backgroundColor = '#10b981';
        btnEnviar.textContent = 'Enviando...';
        btnEnviar.disabled = true;
    }
    
    /**
     * MANIPULACIÓN DEL DOM - Mostrar mensaje de error general
     */
    function mostrarMensajeErrorGeneral() {
        // Verificar si ya existe mensaje de error
        const mensajeExistente = document.getElementById('mensajeErrorGeneral');
        if (mensajeExistente) {
            mensajeExistente.remove();
        }
        
        // Crear elemento de mensaje
        const mensajeDiv = document.createElement('div');
        mensajeDiv.id = 'mensajeErrorGeneral';
        mensajeDiv.className = 'alert alert-error';
        mensajeDiv.style.marginTop = '20px';
        mensajeDiv.innerHTML = '<h3>⚠ Error de Validación</h3><p>Por favor, corrija los errores marcados antes de continuar.</p>';
        
        // Insertar antes del formulario
        form.parentNode.insertBefore(mensajeDiv, form);
        
        // Eliminar mensaje después de 5 segundos
        setTimeout(function() {
            mensajeDiv.style.animation = 'fadeOut 0.5s ease';
            setTimeout(function() {
                mensajeDiv.remove();
            }, 500);
        }, 5000);
    }
    
    /**
     * MANIPULACIÓN DEL DOM - Scroll al primer error
     */
    function scrollAPrimerError() {
        const primerError = document.querySelector('.error-message:not(:empty)');
        if (primerError) {
            primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    /**
     * EVENTO - Limpiar formulario
     */
    btnLimpiar.addEventListener('click', function() {
        // Limpiar todos los mensajes de error
        errorNombre.textContent = '';
        errorCorreo.textContent = '';
        errorTipo.textContent = '';
        errorPrioridad.textContent = '';
        errorDescripcion.textContent = '';
        
        // Eliminar clases de error
        nombreInput.classList.remove('error');
        correoInput.classList.remove('error');
        tipoProblemaSelect.classList.remove('error');
        descripcionTextarea.classList.remove('error');
        
        // Resetear contador
        contadorCaracteres.textContent = '0 caracteres';
        contadorCaracteres.style.color = '#64748b';
        
        // Eliminar mensaje de error general si existe
        const mensajeError = document.getElementById('mensajeErrorGeneral');
        if (mensajeError) {
            mensajeError.remove();
        }
    });
    
    /**
     * EFECTO VISUAL - Resaltar campo al hacer focus
     */
    const todosLosCampos = [nombreInput, correoInput, tipoProblemaSelect, descripcionTextarea];
    
    todosLosCampos.forEach(function(campo) {
        campo.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'all 0.3s ease';
        });
        
        campo.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    /**
     * ANIMACIÓN - Botones con efecto hover mejorado
     */
    const botones = [btnEnviar, btnLimpiar];
    
    botones.forEach(function(boton) {
        boton.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 16px rgba(0, 0, 0, 0.2)';
        });
        
        boton.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
    
    /**
     * ELIMINACIÓN DINÁMICA - Eliminar mensajes de error de PHP después de 8 segundos
     */
    const mensajesError = document.getElementById('mensajesError');
    if (mensajesError) {
        setTimeout(function() {
            mensajesError.style.animation = 'fadeOut 1s ease';
            setTimeout(function() {
                mensajesError.remove();
            }, 1000);
        }, 8000);
    }
});

/**
 * ESTILOS CSS DINÁMICOS ADICIONALES
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes fadeOut {
        from {
            opacity: 1;
        }
        to {
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
