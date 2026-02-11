<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="container">
        <!-- ENCABEZADO CON INFORMACIÓN PERSONAL -->
        <header class="header">
            <h1>Sistema de Gestión de Solicitudes de Soporte Técnico</h1>
            <div class="info-personal">
                <p><strong>Estudiante:</strong> Josue Nicolas Muñoz Gualotuña </p>
                <p><strong>Asignatura:</strong> Desarrollo Web Full Stack</p>
                <p><strong>Universidad:</strong> Universidad de las Fuerzas Armadas ESPE</p>
            </div>
        </header>

        <!-- MENSAJES DE ERROR (si existen) -->
        <?php if (isset($errores) && count($errores) > 0): ?>
            <div id="mensajesError" class="alert alert-error">
                <h3>Se encontraron los siguientes errores:</h3>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO DE SOLICITUD -->
        <div class="form-container">
            <h2>Nueva Solicitud de Soporte</h2>
            <form id="formSolicitud" method="POST" action="index.php">
                <input type="hidden" name="accion" value="crear_solicitud">
                
                <!-- Campo: Nombre del Solicitante -->
                <div class="form-group">
                    <label for="nombre">Nombre Completo del Solicitante: *</label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        class="form-control"
                        value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>"
                        placeholder="Ingrese su nombre completo"
                    >
                    <span class="error-message" id="errorNombre"></span>
                </div>

                <!-- Campo: Correo Electrónico -->
                <div class="form-group">
                    <label for="correo">Correo Electrónico: *</label>
                    <input 
                        type="email" 
                        id="correo" 
                        name="correo" 
                        class="form-control"
                        value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>"
                        placeholder="correo@example.com"
                    >
                    <span class="error-message" id="errorCorreo"></span>
                </div>

                <!-- Campo: Tipo de Problema (Select) -->
                <div class="form-group">
                    <label for="tipo_problema">Tipo de Problema: *</label>
                    <select id="tipo_problema" name="tipo_problema" class="form-control">
                        <option value="">-- Seleccione una opción --</option>
                        <?php 
                        // Recorrer arreglo indexado con foreach
                        foreach ($tiposProblemas as $tipo): 
                            $selected = (isset($_POST['tipo_problema']) && $_POST['tipo_problema'] === $tipo) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $tipo; ?>" <?php echo $selected; ?>>
                                <?php echo $tipo; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-message" id="errorTipo"></span>
                </div>

                <!-- Campo: Prioridad (Radio Buttons) -->
                <div class="form-group">
                    <label>Prioridad de la Solicitud: *</label>
                    <div class="radio-group">
                        <?php 
                        // Recorrer arreglo multidimensional con foreach
                        foreach ($prioridades as $nivel => $info): 
                            $checked = (isset($_POST['prioridad']) && $_POST['prioridad'] === $nivel) ? 'checked' : '';
                        ?>
                            <label class="radio-label">
                                <input 
                                    type="radio" 
                                    name="prioridad" 
                                    value="<?php echo $nivel; ?>"
                                    <?php echo $checked; ?>
                                >
                                <span class="radio-text"><?php echo $nivel; ?></span>
                                <span class="radio-info">(Respuesta en: <?php echo $info['tiempo_respuesta']; ?>)</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <span class="error-message" id="errorPrioridad"></span>
                </div>

                <!-- Campo: Descripción del Problema (Textarea) -->
                <div class="form-group">
                    <label for="descripcion">Descripción Detallada del Problema: *</label>
                    <textarea 
                        id="descripcion" 
                        name="descripcion" 
                        class="form-control"
                        rows="6"
                        placeholder="Describa el problema con el mayor detalle posible (mínimo 10 caracteres)"
                    ><?php echo isset($_POST['descripcion']) ? htmlspecialchars($_POST['descripcion']) : ''; ?></textarea>
                    <span class="error-message" id="errorDescripcion"></span>
                    <div id="contadorCaracteres" class="contador">0 caracteres</div>
                </div>

                <!-- Botones -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="btnEnviar">
                        Registrar Solicitud
                    </button>
                    <button type="reset" class="btn btn-secondary" id="btnLimpiar">
                        Limpiar Formulario
                    </button>
                </div>

                <p class="form-note">* Campos obligatorios</p>
            </form>
        </div>

        <!-- Sección de Información -->
        <div class="info-section">
            <h3>Información del Sistema</h3>
            <p>Este sistema permite registrar y gestionar solicitudes de soporte técnico de manera eficiente.</p>
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Disponibilidad</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">< 2h</span>
                    <span class="stat-label">Prioridad Alta</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Satisfacción</span>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript para validación y manipulación del DOM -->
    <script src="assets/js/validacion.js"></script>
</body>
</html>
