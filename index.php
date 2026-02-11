<?php
/**
 * Sistema de Gestión de Solicitudes de Soporte Técnico
 * Archivo principal - Punto de entrada de la aplicación
 * Autor: Nicolás Muñoz 
 * Asignatura: Desarrollo Web
 * Fecha: Febrero 2026
 */

// Iniciar sesión para manejo de datos
session_start();

// Definir constantes de la aplicación
define('BASE_PATH', __DIR__);
define('APP_NAME', 'Sistema de Soporte Técnico');

// Incluir controlador principal
require_once BASE_PATH . '/controllers/SolicitudController.php';

// Instanciar el controlador
$controller = new SolicitudController();

// Verificar si hay datos POST (formulario enviado)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    // Procesar la solicitud
    $controller->procesarSolicitud();
} else {
    // Mostrar formulario
    $controller->mostrarFormulario();
}
?>
