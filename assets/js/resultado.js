/**
 * Script para la Página de Resultados
 * Sistema de Gestión de Solicitudes de Soporte
 * Autor: Nicolás Piedra
 */

// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    
    /**
     * ANIMACIÓN DE ENTRADA - Elementos de la página
     */
    const elementos = document.querySelectorAll('.solicitud-detalle, .estadisticas-section, .json-view, .info-lista, .timeline');
    
    elementos.forEach(function(elemento, index) {
        // Agregar animación con delay
        elemento.style.opacity = '0';
        elemento.style.transform = 'translateY(20px)';
        
        setTimeout(function() {
            elemento.style.transition = 'all 0.5s ease';
            elemento.style.opacity = '1';
            elemento.style.transform = 'translateY(0)';
        }, index * 150);
    });
    
    /**
     * EFECTO HOVER - Tarjetas de estadísticas
     */
    const tarjetasEstadisticas = document.querySelectorAll('.stat-card');
    
    tarjetasEstadisticas.forEach(function(tarjeta) {
        tarjeta.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.05)';
            this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.3)';
        });
        
        tarjeta.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-5px) scale(1)';
            this.style.boxShadow = '0 12px 24px rgba(0, 0, 0, 0.2)';
        });
    });
    
    /**
     * INTERACTIVIDAD - Resaltar JSON al hacer click
     */
    const jsonDisplay = document.getElementById('jsonDisplay');
    
    if (jsonDisplay) {
        jsonDisplay.addEventListener('click', function() {
            // Seleccionar todo el texto
            const range = document.createRange();
            range.selectNodeContents(this);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            
            // Mostrar mensaje de confirmación
            mostrarMensajeTemporal('Código JSON seleccionado - Puede copiarlo con Ctrl+C');
            
            // Cambiar estilo temporalmente
            this.style.backgroundColor = '#0f172a';
            setTimeout(() => {
                this.style.backgroundColor = '#1e293b';
            }, 500);
        });
    }
    
    /**
     * ANIMACIÓN - Línea de tiempo con efecto de progreso
     */
    const itemsTimeline = document.querySelectorAll('.timeline-item');
    
    itemsTimeline.forEach(function(item, index) {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-30px)';
        
        setTimeout(function() {
            item.style.transition = 'all 0.6s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, 500 + (index * 200));
    });
    
    /**
     * EFECTO VISUAL - Tabla de detalles con hover en filas
     */
    const filasTabla = document.querySelectorAll('.tabla-detalle tr');
    
    filasTabla.forEach(function(fila) {
        fila.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f1f5f9';
            this.style.transform = 'scale(1.01)';
            this.style.transition = 'all 0.3s ease';
        });
        
        fila.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'transparent';
            this.style.transform = 'scale(1)';
        });
    });
    
    /**
     * CONTADOR ANIMADO - Estadísticas
     */
    const valoresEstadisticas = document.querySelectorAll('.stat-value');
    
    valoresEstadisticas.forEach(function(valor) {
        const textoOriginal = valor.textContent;
        const numeroMatch = textoOriginal.match(/[\d.]+/);
        
        if (numeroMatch) {
            const numeroFinal = parseFloat(numeroMatch[0]);
            const unidad = textoOriginal.replace(numeroMatch[0], '').trim();
            
            animarContador(valor, 0, numeroFinal, 1000, unidad);
        }
    });
    
    /**
     * FUNCIÓN - Animar contador numérico
     */
    function animarContador(elemento, inicio, fin, duracion, unidad) {
        const incremento = (fin - inicio) / (duracion / 16);
        let valorActual = inicio;
        
        const timer = setInterval(function() {
            valorActual += incremento;
            
            if (valorActual >= fin) {
                valorActual = fin;
                clearInterval(timer);
            }
            
            elemento.textContent = valorActual.toFixed(2) + ' ' + unidad;
        }, 16);
    }
    
    /**
     * ELIMINAR MENSAJE DE ÉXITO - Después de 10 segundos
     */
    const mensajeExito = document.getElementById('mensajeExito');
    
    if (mensajeExito) {
        // Agregar icono animado
        const icono = document.createElement('span');
        icono.textContent = '✓';
        icono.style.fontSize = '3rem';
        icono.style.display = 'inline-block';
        icono.style.animation = 'checkmark 0.8s ease';
        
        setTimeout(function() {
            mensajeExito.style.animation = 'fadeOut 1s ease';
            setTimeout(function() {
                mensajeExito.style.display = 'none';
            }, 1000);
        }, 10000);
    }
    
    /**
     * EFECTO PARALLAX - Secciones
     */
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('.header');
        
        if (header) {
            header.style.transform = 'translateY(' + (scrolled * 0.5) + 'px)';
        }
    });
    
    /**
     * MOSTRAR MENSAJE TEMPORAL
     */
    function mostrarMensajeTemporal(mensaje) {
        // Crear elemento
        const div = document.createElement('div');
        div.textContent = mensaje;
        div.style.position = 'fixed';
        div.style.bottom = '20px';
        div.style.right = '20px';
        div.style.backgroundColor = '#10b981';
        div.style.color = 'white';
        div.style.padding = '15px 25px';
        div.style.borderRadius = '8px';
        div.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.2)';
        div.style.zIndex = '1000';
        div.style.animation = 'slideInRight 0.5s ease';
        
        document.body.appendChild(div);
        
        // Eliminar después de 3 segundos
        setTimeout(function() {
            div.style.animation = 'fadeOut 0.5s ease';
            setTimeout(function() {
                div.remove();
            }, 500);
        }, 3000);
    }
});

/**
 * FUNCIÓN GLOBAL - Imprimir solicitud
 */
function imprimirSolicitud() {
    // Ocultar elementos no necesarios para impresión
    const botonesAccion = document.querySelector('.acciones');
    const footer = document.querySelector('.footer');
    
    if (botonesAccion) botonesAccion.style.display = 'none';
    if (footer) footer.style.display = 'none';
    
    // Imprimir
    window.print();
    
    // Restaurar elementos
    setTimeout(function() {
        if (botonesAccion) botonesAccion.style.display = 'flex';
        if (footer) footer.style.display = 'block';
    }, 100);
}

/**
 * ESTILOS CSS DINÁMICOS PARA ANIMACIONES
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes checkmark {
        0% {
            transform: scale(0) rotate(-45deg);
            opacity: 0;
        }
        50% {
            transform: scale(1.2) rotate(0deg);
        }
        100% {
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
    }
    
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
