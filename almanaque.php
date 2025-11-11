<?php
// =========================================================================
// PARTE PHP: Lógica para generar y navegar el calendario
// =========================================================================

// Obtener el mes y año actual o de la solicitud (navegación)
// Por defecto, usa el mes y año actuales si no hay parámetros en la URL
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Validación básica de mes y año
if ($month < 1 || $month > 12) {
    $month = (int)date('m');
}
if ($year < 1900 || $year > 2100) { // Limite el año por si acaso
    $year = (int)date('Y');
}

// 1. Calcular el primer día del mes actual
$firstDayOfMonthTimestamp = mktime(0, 0, 0, $month, 1, $year);

// 2. Determinar cuántos días tiene el mes
$numberDays = (int)date('t', $firstDayOfMonthTimestamp);

// 3. Obtener el nombre del mes y el año (para la cabecera del calendario)
// Se usa 'strftime' con el idioma español si es posible, o 'date' si no
setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'es'); // Intentar establecer el locale español
$monthName = strftime('%B', $firstDayOfMonthTimestamp);
$calendarTitle = ucwords($monthName) . " " . $year;

// 4. Determinar el día de la semana en que cae el primer día (0=Dom, 6=Sáb)
// La función 'date("w")' en PHP devuelve 0 para Domingo.
$firstDayOfWeek = (int)date('w', $firstDayOfMonthTimestamp); // 0 (Dom) a 6 (Sáb)

// 5. Preparar la navegación: Mes anterior y Mes siguiente
$prevMonth = $month - 1;
$prevYear = $year;
$nextMonth = $month + 1;
$nextYear = $year;

// Ajustar los límites de año (si el mes es Enero o Diciembre)
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// Definir los días de la semana
$daysOfWeek = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
$currentDay = (int)date('d');
$currentMonth = (int)date('m');
$currentYear = (int)date('Y');

// =========================================================================
// PARTE HTML/CSS/JS: Presentación del calendario
// =========================================================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Almanaque Mensual PHP</title>
    <style>
        body { font-family: 'Arial', sans-serif; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; margin: 0; background-color: #f4f4f4; padding-top: 50px; }
        .calendar-container { width: 100%; max-width: 450px; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); overflow: hidden; }
        
        .calendar-header { display: flex; justify-content: space-between; align-items: center; padding: 15px; background-color: #007bff; color: white; }
        .calendar-header a { color: white; text-decoration: none; font-size: 1.5em; padding: 0 10px; }
        .calendar-header h2 { margin: 0; font-size: 1.5em; text-transform: capitalize; }
        
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; padding: 10px; }
        .day-name { font-weight: bold; padding: 10px 5px; background-color: #e9ecef; border-bottom: 1px solid #ccc; }
        .day-cell { padding: 12px 5px; border-radius: 4px; transition: background-color 0.1s; }
        .day-cell:hover:not(.empty-cell) { background-color: #ffc107; cursor: pointer; }
        
        /* Estilos especiales */
        .weekend { color: #dc3545; } /* Días de fin de semana (Domingo/Sábado) */
        .today { background-color: #28a745; color: white; font-weight: bold; }
        .today:hover { background-color: #1e7e34 !important; }
        .empty-cell { visibility: hidden; }
    </style>
</head>
<body>

<div class="calendar-container">
    
    <div class="calendar-header">
        <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>">&lt;</a>
        <h2><?php echo $calendarTitle; ?></h2>
        <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>">&gt;</a>
    </div>

    <div class="calendar-grid">
        
        <?php foreach ($daysOfWeek as $index => $day): ?>
            <div class="day-name <?php echo ($index == 0 || $index == 6) ? 'weekend' : ''; ?>"><?php echo $day; ?></div>
        <?php endforeach; ?>

        <?php
        // Ajustar el inicio: si el primer día es Lunes (1), no hay celdas vacías
        // Si el primer día es Domingo (0), necesitamos 6 celdas vacías para que empiece en Lunes (si queremos la semana Lunes-Domingo), pero con la convención de PHP (Dom=0) lo mantenemos como está.
        // PHP: Dom=0, Lun=1, ..., Sáb=6.
        // Hacemos el loop para las celdas vacías
        for ($i = 0; $i < $firstDayOfWeek; $i++): 
        ?>
            <div class="day-cell empty-cell"></div>
        <?php endfor; ?>
        
        <?php 
        for ($day = 1; $day <= $numberDays; $day++): 
            
            // Calcular el índice del día de la semana para aplicar estilos de fin de semana
            // Usamos un contador basado en el primer día de la semana + el día actual
            $dayIndex = ($firstDayOfWeek + $day - 1) % 7;
            $isWeekend = ($dayIndex == 0 || $dayIndex == 6); // 0=Dom, 6=Sáb
            
            // Determinar si es el día de hoy
            $isToday = ($day == $currentDay && $month == $currentMonth && $year == $currentYear);
            
            // Aplicar clases CSS
            $classes = "day-cell";
            if ($isWeekend) $classes .= " weekend";
            if ($isToday) $classes .= " today";
        ?>
            <div class="<?php echo $classes; ?>">
                <?php echo $day; ?>
            </div>
        <?php endfor; ?>

        <?php
        $lastDayIndex = ($firstDayOfWeek + $numberDays - 1) % 7; // El índice del día de la semana del último día