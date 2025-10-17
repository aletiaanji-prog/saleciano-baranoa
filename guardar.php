<?php
// Configuración simple
$archivo = __DIR__ . DIRECTORY_SEPARATOR . 'estudiantes.txt';

function limpiar($valor) {
    // Evitar funciones deprecadas; limpiar contenido eliminando etiquetas y espacios
    return trim(strip_tags($valor ?? ''));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir y sanitizar
    $nombres   = limpiar($_POST['nombres'] ?? '');
    $apellidos = limpiar($_POST['apellidos'] ?? '');
    $documento = limpiar($_POST['documento'] ?? '');
    $grado     = limpiar($_POST['grado'] ?? '');
    $padre     = limpiar($_POST['padre'] ?? '');
    $telefono  = limpiar($_POST['telefono'] ?? '');
    $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

    // Validaciones simples del lado servidor
    $errores = [];
    if ($nombres === '')   { $errores[] = 'Nombres es obligatorio.'; }
    if ($apellidos === '') { $errores[] = 'Apellidos es obligatorio.'; }
    if ($documento === '') { $errores[] = 'Documento es obligatorio.'; }
    if ($grado === '')     { $errores[] = 'Grado es obligatorio.'; }
    if ($padre === '')     { $errores[] = 'Padre/Madre es obligatorio.'; }
    if ($telefono === '')  { $errores[] = 'Teléfono es obligatorio.'; }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errores[] = 'Email no es válido.'; }

    if (empty($errores)) {
        // Validar que el documento no esté registrado previamente
        if (file_exists($archivo)) {
            $lineas_existentes = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lineas_existentes as $l) {
                $partes = explode(' | ', $l);
                // Estructura esperada: [fecha, nombres, apellidos, documento, grado, padre, telefono, email]
                if (count($partes) === 8) {
                    $docExistente = trim($partes[3] ?? '');
                    if ($docExistente !== '' && strcasecmp($docExistente, $documento) === 0) {
                        $errores[] = 'El documento ya se encuentra registrado. No es posible registrar al estudiante dos veces.';
                        break;
                    }
                }
            }
        }

    }

    if (empty($errores)) {
        // Asegurar creación de archivo
        if (!file_exists($archivo)) {
            touch($archivo);
        }

        // Construir línea
        date_default_timezone_set('America/Bogota');
        $fecha = date('Y-m-d H:i:s');
        $linea = sprintf("%s | %s | %s | %s | %s | %s | %s | %s\n",
            $fecha, $nombres, $apellidos, $documento, $grado, $padre, $telefono, $email
        );

        // Guardar de manera atómica simple
        $res = @file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);
        if ($res === false) {
            $errores[] = 'No se pudieron guardar los datos. Verifique permisos de escritura en la carpeta del sitio.';
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo empty($errores) ? 'Confirmación Exitosa' : 'Errores en el formulario'; ?></title>
        <link rel="stylesheet" href="estilos.css">
        <link rel="stylesheet" href="estilos.theme.css">
    </head>
    <body>
        <div class="contenedor">
            <div class="encabezado">
                <img class="logo" src="imagenes/logo.jpg" alt="Logo Centro Educativo Salesiano de Baranoa">
                <div class="texto">
                    <h1>🎓 Centro Educativo Salesiano de Baranoa</h1>
                    <p>Confirmación de Cupo - Año 2026</p>
                </div>
            </div>

            <div class="formulario-caja">
                <?php if (empty($errores)) : ?>
                    <div class="exito">
                        <h2>✅ ¡Cupo Confirmado Exitosamente!</h2>
                        <p><strong>Estudiante:</strong> <?php echo htmlspecialchars($nombres . ' ' . $apellidos); ?></p>
                        <p><strong>Documento:</strong> <?php echo htmlspecialchars($documento); ?></p>
                        <p><strong>Grado:</strong> <?php echo htmlspecialchars($grado); ?></p>
                        <p><strong>Padre/Madre:</strong> <?php echo htmlspecialchars($padre); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($telefono); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                    </div>
                    <p style="text-align: center; margin-top: 20px;">
                        El colegio se comunicará con usted en los próximos días para completar el proceso de matrícula.
                    </p>
                <?php else: ?>
                    <div class="exito" style="background:#f8d7da; border-color:#dc3545;">
                        <h2 style="color:#dc3545;">❌ Hay errores en el formulario</h2>
                        <ul style="margin-left:18px; color:#721c24;">
                            <?php foreach ($errores as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div style="text-align:center;">
                        <a href="index.html" class="boton-volver">Volver y corregir</a>
                    </div>
                <?php endif; ?>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="index.html" class="boton-volver">Volver al Inicio</a>
                    <a href="admin.php" class="boton-volver" style="margin-left:10px;">Ver registros</a>
                </div>
            </div>

            <div class="pie">
                <p>Centro Educativo Salesiano de Baranoa - 2025</p>
                <p><em>"Formando buenos cristianos y honrados ciudadanos"</em></p>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    header('Location: index.html');
    exit();
}
