<?php
/**
 * Modelo de Solicitud de Soporte
 * Maneja la lógica de negocio y estructura de datos
 */

class SolicitudModel {
    
    // Arreglo asociativo para almacenar la solicitud actual
    private $solicitudActual;
    
    // Arreglo indexado de tipos de problemas
    private $tiposProblemas = [
        'Hardware',
        'Software',
        'Red',
        'Otro'
    ];
    
    // Arreglo multidimensional de prioridades con sus características
    private $prioridades = [
        'Alta' => [
            'nivel' => 1,
            'tiempo_respuesta' => '2 horas',
            'color' => '#dc3545'
        ],
        'Media' => [
            'nivel' => 2,
            'tiempo_respuesta' => '24 horas',
            'color' => '#ffc107'
        ],
        'Baja' => [
            'nivel' => 3,
            'tiempo_respuesta' => '72 horas',
            'color' => '#28a745'
        ]
    ];
    
    // Contador de solicitudes (simulado)
    private static $contadorSolicitudes = 1000;
    
    /**
     * Constructor de la clase
     */
    public function __construct() {
        $this->solicitudActual = [];
    }
    
    /**
     * Crear una nueva solicitud con los datos del formulario
     * @param array $datos - Datos del formulario
     * @return array - Solicitud creada
     */
    public function crearSolicitud($datos) {
        // Incrementar contador
        self::$contadorSolicitudes++;
        
        // Crear arreglo asociativo con la estructura completa de la solicitud
        $this->solicitudActual = [
            'id' => 'SOL-' . self::$contadorSolicitudes,
            'solicitante' => $datos['nombre'],
            'correo' => $datos['correo'],
            'tipo_problema' => $datos['tipo_problema'],
            'prioridad' => $datos['prioridad'],
            'descripcion' => $datos['descripcion'],
            'fecha_registro' => date('Y-m-d H:i:s'),
            'estado' => $this->determinarEstado($datos['prioridad']),
            'info_prioridad' => $this->prioridades[$datos['prioridad']]
        ];
        
        return $this->solicitudActual;
    }
    
    /**
     * Determinar el estado inicial según la prioridad
     * Uso de operadores de comparación y estructura if/else
     * @param string $prioridad
     * @return string
     */
    private function determinarEstado($prioridad) {
        // Operador de comparación estricta
        if ($prioridad === 'Alta') {
            return 'En Proceso Urgente';
        } elseif ($prioridad === 'Media') {
            return 'Registrada - Pendiente';
        } else {
            return 'Registrada';
        }
    }
    
    /**
     * Validar datos de la solicitud
     * Uso de operadores lógicos y condicionales
     * @param array $datos
     * @return array - Array con 'valido' y 'errores'
     */
    public function validarSolicitud($datos) {
        $errores = [];
        $valido = true;
        
        // Validación de nombre (operador lógico AND)
        if (!isset($datos['nombre']) || empty(trim($datos['nombre']))) {
            $errores[] = 'El nombre del solicitante es obligatorio';
            $valido = false;
        }
        
        // Validación de correo (operadores lógicos)
        if (!isset($datos['correo']) || empty(trim($datos['correo']))) {
            $errores[] = 'El correo electrónico es obligatorio';
            $valido = false;
        } elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El formato del correo electrónico no es válido';
            $valido = false;
        }
        
        // Validación de tipo de problema
        if (!isset($datos['tipo_problema']) || !in_array($datos['tipo_problema'], $this->tiposProblemas)) {
            $errores[] = 'Debe seleccionar un tipo de problema válido';
            $valido = false;
        }
        
        // Validación de prioridad
        if (!isset($datos['prioridad']) || !array_key_exists($datos['prioridad'], $this->prioridades)) {
            $errores[] = 'Debe seleccionar una prioridad válida';
            $valido = false;
        }
        
        // Validación de descripción (operador de comparación)
        if (!isset($datos['descripcion']) || strlen(trim($datos['descripcion'])) < 10) {
            $errores[] = 'La descripción debe tener al menos 10 caracteres';
            $valido = false;
        }
        
        return [
            'valido' => $valido,
            'errores' => $errores
        ];
    }
    
    /**
     * Obtener tipos de problemas
     * @return array
     */
    public function getTiposProblemas() {
        return $this->tiposProblemas;
    }
    
    /**
     * Obtener prioridades
     * @return array
     */
    public function getPrioridades() {
        return $this->prioridades;
    }
    
    /**
     * Calcular estadísticas de la solicitud
     * Uso de operadores aritméticos
     * @return array
     */
    public function calcularEstadisticas() {
        $horaRegistro = strtotime($this->solicitudActual['fecha_registro']);
        $horaActual = time();
        
        // Operadores aritméticos: resta y división
        $tiempoTranscurrido = $horaActual - $horaRegistro;
        $minutosTranscurridos = $tiempoTranscurrido / 60;
        
        return [
            'tiempo_transcurrido_minutos' => round($minutosTranscurridos, 2),
            'prioridad_nivel' => $this->solicitudActual['info_prioridad']['nivel'],
            'tiempo_respuesta_esperado' => $this->solicitudActual['info_prioridad']['tiempo_respuesta']
        ];
    }
}
?>
