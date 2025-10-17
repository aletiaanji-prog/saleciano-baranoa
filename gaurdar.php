<?php
// Archivo donde se guardarán los datos
$archivo = 'estudiantes.txt';

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir los datos del formulario
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $documento = $_POST['documento'];
    $grado = $_POST['grado'];
    $padre = $_POST['padre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    
    // Fecha y hora actual
    $fecha = date('Y-m-d H:i:s');
    
    // Formato de la línea a guardar
    $linea = "$fecha | $nombres | $apellidos | $documento | $grado | $padre | $telefono | $email\n";
    
    // Guardar en el archivo
    file_put_contents($archivo, $linea, FILE_APPEND);
    
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmación Exitosa</title>
        <link rel="stylesheet" href="estilos.css">
    </head>
    <body>
        <div class="contenedor">
            <div class="encabezado">
                <h1>🎓 Centro Educativo Salesiano de Baranoa</h1>
                <p>Confirmación de Cupo - Año 2026</p>
            </div>

            <div class="formulario-caja">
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
                
                <div style="text-align: center;">
                    <a href="index.html" class="boton-volver">Volver al Inicio</a>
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
    // Si acceden directamente sin enviar formulario
    header('Location: index.html');
    exit();
}
?>