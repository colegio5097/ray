<?php
// =========================================================================
// PARTE PHP: ESTRUCTURA DE DATOS Y LÓGICA DE LA TABLA
// =========================================================================

// 1. Definición de las horas del día (filas de la tabla)
$horas = [
    '13:30 - 08:15',
    '08:15 - 09:00',
    '09:00 - 09:45',
    '09:45 - 10:00', // Recreo
    '10:00 - 10:45',
    '10:45 - 11:30',
    '11:30 - 12:15',
    '12:15 - 13:00',
];

// 2. Definición de los días de la semana (columnas de la tabla)
$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

// 3. Matriz de datos del horario 
$horario = [];

// Función para simplificar la entrada de datos en la matriz
function set_clase($hora_idx, $dia_idx, $profesor, $materia, $curso, $division)
{
    global $horario;
    $horario[$hora_idx][$dia_idx] = [
        'profesor' => $profesor,
        'materia' => $materia,
        'curso' => $curso,
        'division' => $division
    ];
}

// 4. Llenar el horario con datos de ejemplo
// Lunes
set_clase(0, 0, 'Prof. García', 'Matemáticas', '1er', 'A');
set_clase(1, 0, 'Prof. García', 'Matemáticas', '1er', 'A');
set_clase(2, 0, 'Prof. Pérez', 'Lengua', '3er', 'B');
// RECREO (índice 3)
set_clase(4, 0, 'Prof. López', 'Física', '5to', 'A');
set_clase(5, 0, 'Prof. López', 'Física', '5to', 'A');
set_clase(6, 0, 'Prof. Sánchez', 'Historia', '2do', 'C');
set_clase(7, 0, 'Prof. Sánchez', 'Historia', '2do', 'C');

// Martes
set_clase(0, 1, 'Prof. Martínez', 'Química', '4to', 'B');
set_clase(1, 1, 'Prof. Martínez', 'Química', '4to', 'B');
set_clase(2, 1, 'Prof. Díaz', 'Inglés', '1er', 'A');
// RECREO (índice 3)
set_clase(4, 1, 'Prof. Gómez', 'Informática', '6to', 'C');
set_clase(5, 1, 'Prof. Gómez', 'Informática', '6to', 'C');
set_clase(6, 1, 'Prof. García', 'Matemáticas', '2do', 'C');
set_clase(7, 1, 'Prof. García', 'Matemáticas', '2do', 'C');
// ... Continuar llenando los demás días ...

// 5. Función para obtener el contenido de una celda
function get_clase_content($hora_idx, $dia_idx)
{
    global $horario;

    // Si es recreo (índice 3)
    if ($hora_idx === 3) {
        return '<div class="recreo">RECREO</div>';
    }

    // Si hay clase
    if (isset($horario[$hora_idx][$dia_idx])) {
        $clase = $horario[$hora_idx][$dia_idx];
        return "
            <div class='clase'>
                <strong>{$clase['profesor']}</strong>
                <p class='materia'>{$clase['materia']}</p>
                <p class='curso'>{$clase['curso']} {$clase['division']}</p>
            </div>
        ";
    }

    // Si la celda está vacía
    return '<div class="libre">Libre</div>';
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Horario de Profesores</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background-color: #f8f9fa;
        }

        /* Contenedor con ancho del 75% y centrado */
        .container {
            max-width: 75%;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .schedule-table th,
        .schedule-table td {
            border: 1px solid #dee2e6;
            padding: 3px;
            /* ⬅️ REDUCIDO: Padding de la celda */
            text-align: center;
            height: 55px;
            /* ⬅️ REDUCIDO: Altura mínima de la celda */
            vertical-align: middle;
        }

        /* Estilo para la cabecera (Días) */
        .schedule-table th {
            background-color: #007bff;
            color: white;
            font-size: 1em;
        }

        /* Estilo para la primera columna (Horas) */
        .schedule-table td:first-child {
            background-color: #e9ecef;
            font-weight: bold;
            width: 10%;
            font-size: 0.85em;
            /* Ligeramente más pequeña para ahorrar espacio */
        }

        /* Contenido de la celda de clase: Interlineado Compacto */
        .clase {
            background-color: #d4edda;
            border-radius: 3px;
            padding: 1px;
            /* ⬅️ REDUCIDO: Padding interno de la clase */
            font-size: 0.8em;
            /* ⬅️ REDUCIDO: Tamaño de fuente general */
            line-height: 1.1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .clase strong {
            font-size: 1em;
            color: #155724;
            line-height: 1.1;
        }

        .clase p {
            margin: 0;
            line-height: 1.1;
        }

        .clase .curso {
            font-style: italic;
            font-size: 0.9em;
            /* Relativo al tamaño de la clase (0.8em) */
        }

        /* Estilo para Recreo */
        .recreo {
            background-color: #ffc107;
            color: #856404;
            font-weight: bold;
            font-size: 0.9em;
            /* Reducido */
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Estilo para celda Libre */
        .libre {
            background-color: #f8f9fa;
            color: #6c757d;
            font-style: italic;
        }
    </style>










</head>

<body>

    <div class="container">
        <h3>Horario General de Profesores 🗓️</h3>

        <table class="schedule-table">
            <thead>
                <tr>
                    <th>Hora</th>
                    <?php foreach ($dias as $dia): ?>
                        <th><?php echo $dia; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horas as $hora_idx => $hora_str): ?>
                    <tr>
                        <td><?php echo $hora_str; ?></td>

                        <?php foreach ($dias as $dia_idx => $dia_str): ?>
                            <td>
                                <?php
                                // Inserta el contenido (Clase, Recreo o Libre)
                                echo get_clase_content($hora_idx, $dia_idx);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>

</html>