<?php
/**
 * Controlador de Solicitudes
 * Maneja la lógica de control entre el modelo y las vistas
 */

require_once BASE_PATH . '/models/SolicitudModel.php';

class SolicitudController {
    
    private $model;
    
    /**
     * Constructor - Inicializa el modelo
     */
    public function __construct() {
        $this->model = new SolicitudModel();
    }
    
    /**
     * Mostrar formulario de solicitud
     * Carga la vista del formulario
     */
    public function mostrarFormulario() {
        // Obtener datos del modelo para la vista
        $tiposProblemas = $this->model->getTiposProblemas();
        $prioridades = $this->model->getPrioridades();
        
        // Incluir la vista del formulario
        require_once BASE_PATH . '/views/formulario.php';
    }
    
    /**
     * Procesar solicitud enviada por POST
     * Valida y crea la solicitud, luego muestra el resultado
     */
    public function procesarSolicitud() {
        // Captura de datos POST
        $datosPost = [
            'nombre' => $_POST['nombre'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'tipo_problema' => $_POST['tipo_problema'] ?? '',
            'prioridad' => $_POST['prioridad'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? ''
        ];
        
        // Validar datos usando el modelo
        $validacion = $this->model->validarSolicitud($datosPost);
        
        // Estructura if/else para control de flujo
        if ($validacion['valido']) {
            // Datos válidos: crear solicitud
            $solicitud = $this->model->crearSolicitud($datosPost);
            $estadisticas = $this->model->calcularEstadisticas();
            
            // Mostrar vista de resultado exitoso
            require_once BASE_PATH . '/views/resultado.php';
        } else {
            // Datos inválidos: mostrar errores
            $errores = $validacion['errores'];
            $tiposProblemas = $this->model->getTiposProblemas();
            $prioridades = $this->model->getPrioridades();
            
            // Volver a mostrar formulario con errores
            require_once BASE_PATH . '/views/formulario.php';
        }
    }
}
?>
