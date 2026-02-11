<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud Registrada - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="container">
        <!-- ENCABEZADO -->
        <header class="header">
            <h1>Sistema de Gestión de Solicitudes de Soporte Técnico</h1>
            <div class="info-personal">
                <p><strong>Estudiante:</strong> Nicolás Piedra</p>
                <p><strong>Asignatura:</strong> Desarrollo Web Full Stack</p>
            </div>
        </header>

        <!-- MENSAJE DE ÉXITO -->
        <div class="alert alert-success" id="mensajeExito">
            <h2>✓ Solicitud Registrada Exitosamente</h2>
            <p>Su solicitud ha sido procesada y registrada en nuestro sistema.</p>
        </div>

        <!-- DATOS COMPLETOS DE LA SOLICITUD -->
        <div class="resultado-container">
            <h2>Detalles de la Solicitud</h2>
            
            <!-- Información en formato de tabla estructurada -->
            <div class="solicitud-detalle">
                <table class="tabla-detalle">
                    <tr>
                        <th>ID de Solicitud:</th>
                        <td><strong><?php echo htmlspecialchars($solicitud['id']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Solicitante:</th>
                        <td><?php echo htmlspecialchars($solicitud['solicitante']); ?></td>
                    </tr>
                    <tr>
                        <th>Correo Electrónico:</th>
                        <td><?php echo htmlspecialchars($solicitud['correo']); ?></td>
                    </tr>
                    <tr>
                        <th>Tipo de Problema:</th>
                        <td><span class="badge badge-info"><?php echo htmlspecialchars($solicitud['tipo_problema']); ?></span></td>
                    </tr>
                    <tr>
                        <th>Prioridad:</th>
                        <td>
                            <span class="badge badge-prioridad" style="background-color: <?php echo $solicitud['info_prioridad']['color']; ?>">
                                <?php echo htmlspecialchars($solicitud['prioridad']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Descripción:</th>
                        <td class="descripcion-texto"><?php echo nl2br(htmlspecialchars($solicitud['descripcion'])); ?></td>
                    </tr>
                    <tr>
                        <th>Fecha de Registro:</th>
                        <td><?php echo htmlspecialchars($solicitud['fecha_registro']); ?></td>
                    </tr>
                    <tr>
                        <th>Estado Actual:</th>
                        <td>
                            <span class="estado-badge estado-<?php echo strtolower(str_replace(' ', '-', $solicitud['estado'])); ?>">
                                <?php echo htmlspecialchars($solicitud['estado']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tiempo de Respuesta Estimado:</th>
                        <td><?php echo htmlspecialchars($solicitud['info_prioridad']['tiempo_respuesta']); ?></td>
                    </tr>
                </table>
            </div>

            <!-- ESTADÍSTICAS CALCULADAS -->
            <div class="estadisticas-section">
                <h3>Estadísticas de la Solicitud</h3>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">⏱️</div>
                        <div class="stat-value"><?php echo $estadisticas['tiempo_transcurrido_minutos']; ?> min</div>
                        <div class="stat-label">Tiempo Transcurrido</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div class="stat-value">Nivel <?php echo $estadisticas['prioridad_nivel']; ?></div>
                        <div class="stat-label">Nivel de Prioridad</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⏰</div>
                        <div class="stat-value"><?php echo $estadisticas['tiempo_respuesta_esperado']; ?></div>
                        <div class="stat-label">Tiempo de Respuesta</div>
                    </div>
                </div>
            </div>

            <!-- FORMATO TIPO JSON VISUAL -->
            <div class="json-view">
                <h3>Vista JSON de la Solicitud</h3>
                <pre id="jsonDisplay"><?php 
                    // Crear estructura JSON para visualización
                    $jsonData = [
                        'solicitud' => [
                            'id' => $solicitud['id'],
                            'datos_solicitante' => [
                                'nombre' => $solicitud['solicitante'],
                                'correo' => $solicitud['correo']
                            ],
                            'detalles_problema' => [
                                'tipo' => $solicitud['tipo_problema'],
                                'prioridad' => $solicitud['prioridad'],
                                'descripcion' => $solicitud['descripcion']
                            ],
                            'informacion_sistema' => [
                                'fecha_registro' => $solicitud['fecha_registro'],
                                'estado' => $solicitud['estado'],
                                'tiempo_respuesta_estimado' => $solicitud['info_prioridad']['tiempo_respuesta']
                            ]
                        ]
                    ];
                    echo json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                ?></pre>
            </div>

            <!-- LISTA ESTRUCTURADA DE INFORMACIÓN -->
            <div class="info-lista">
                <h3>Información Adicional</h3>
                <ul class="lista-info">
                    <li><strong>Número de seguimiento:</strong> <?php echo $solicitud['id']; ?></li>
                    <li><strong>Canal de comunicación:</strong> Correo Electrónico</li>
                    <li><strong>Departamento asignado:</strong> 
                        <?php 
                        // Uso de operador ternario
                        echo ($solicitud['tipo_problema'] === 'Hardware') ? 'Infraestructura TI' : 
                             (($solicitud['tipo_problema'] === 'Software') ? 'Desarrollo y Aplicaciones' : 
                             (($solicitud['tipo_problema'] === 'Red') ? 'Redes y Comunicaciones' : 'Soporte General'));
                        ?>
                    </li>
                    <li><strong>Próxima actualización:</strong> Recibirá un correo de confirmación en las próximas 24 horas</li>
                </ul>
            </div>

            <!-- LÍNEA DE TIEMPO DEL PROCESO -->
            <div class="timeline">
                <h3>Proceso de Atención</h3>
                <div class="timeline-item completed">
                    <div class="timeline-marker">✓</div>
                    <div class="timeline-content">
                        <h4>Solicitud Recibida</h4>
                        <p><?php echo date('d/m/Y H:i', strtotime($solicitud['fecha_registro'])); ?></p>
                    </div>
                </div>
                <div class="timeline-item active">
                    <div class="timeline-marker">◉</div>
                    <div class="timeline-content">
                        <h4>En Revisión</h4>
                        <p>Análisis del problema reportado</p>
                    </div>
                </div>
                <div class="timeline-item pending">
                    <div class="timeline-marker">○</div>
                    <div class="timeline-content">
                        <h4>Asignación de Técnico</h4>
                        <p>Pendiente</p>
                    </div>
                </div>
                <div class="timeline-item pending">
                    <div class="timeline-marker">○</div>
                    <div class="timeline-content">
                        <h4>Resolución</h4>
                        <p>Pendiente</p>
                    </div>
                </div>
            </div>

            <!-- ACCIONES -->
            <div class="acciones">
                <a href="index.php" class="btn btn-primary">Crear Nueva Solicitud</a>
                <button onclick="imprimirSolicitud()" class="btn btn-secondary">Imprimir Resumen</button>
            </div>
        </div>

        <!-- PIE DE PÁGINA -->
        <footer class="footer">
            <p>© 2026 Sistema de Soporte Técnico - Desarrollado por Nicolás Piedra</p>
            <p>Universidad de las Fuerzas Armadas ESPE</p>
        </footer>
    </div>

    <!-- JavaScript para manipulación del DOM -->
    <script src="assets/js/resultado.js"></script>
</body>
</html>
