<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo</title>
    <link rel="stylesheet" href="estilos.css">
    <link rel="stylesheet" href="estilos.theme.css">
</head>
<body>
    <div class="contenedor" style="max-width: 1200px;">
        <div class="encabezado">
            <img class="logo" src="imagenes/logo.jpg" alt="Logo Centro Educativo Salesiano de Baranoa">
            <div class="texto">
                <h1>🔐 Panel Administrativo</h1>
                <p>Centro Educativo Salesiano de Baranoa</p>
            </div>
        </div>

        <div class="admin-caja">
            <h2>Estudiantes Registrados</h2>
            <?php
            $archivo = 'estudiantes.txt';

            // Orden deseado de grados (incluye nivel inicial)
            $ordenGrados = [
                'Párvulo','Pre-jardín','Jardín','Transición',
                'Primero','Segundo','Tercero','Cuarto','Quinto'
            ];

            $grupos = [];
            foreach ($ordenGrados as $g) { $grupos[$g] = []; }

            if (file_exists($archivo)) {
                $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $total = count($lineas);
                echo "<div class='contador'>Total de estudiantes registrados: $total</div>";

                // Clasificar por grado
                foreach ($lineas as $linea) {
                    $datos = explode(' | ', trim($linea));
                    if (count($datos) === 8) {
                        $grado = trim($datos[4]);
                        if (!isset($grupos[$grado])) { $grupos[$grado] = []; }
                        $grupos[$grado][] = $datos; // [fecha,nombres,apellidos,documento,grado,padre,tel,email]
                    }
                }

                // Mostrar por cada grado en el orden definido
                foreach ($ordenGrados as $grado) {
                    $lista = $grupos[$grado] ?? [];
                    $count = count($lista);
                    echo "<h3 style='margin-top:18px;color:#0b5fb3;'>$grado <span style=\"font-weight:normal;color:#4a5b70;\">($count)</span></h3>";
                    if ($count > 0) {
                        echo "<table class='tabla-estudiantes'>";
                        echo "<tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Documento</th>
                                <th>Padre/Madre</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                              </tr>";
                        $i = 1;
                        // Mostrar más recientes primero dentro del grupo
                        foreach (array_reverse($lista) as $datos) {
                            echo '<tr>';
                            echo '<td>' . $i++ . '</td>';
                            echo '<td>' . htmlspecialchars($datos[0]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[1]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[2]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[3]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[5]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[6]) . '</td>';
                            echo '<td>' . htmlspecialchars($datos[7]) . '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                    } else {
                        echo "<p style='color:#4a5b70; font-size:14px;'>Sin registros</p>";
                    }
                }
            } else {
                echo "<p>No hay estudiantes registrados aún.</p>";
            }
            ?>
            <div style="text-align: center; margin-top: 30px;">
                <a href="index.html" class="boton-volver">Volver al Formulario</a>
            </div>
        </div>

        <div class="pie">
            <p>Centro Educativo Salesiano de Baranoa - 2025</p>
        </div>
    </div>
</body>
</html>