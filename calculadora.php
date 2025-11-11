<?php
// PHP SÓLO se encarga de ejecutar la operación cuando se presiona '='

$display_value = '';
$result_value = '0';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['expression'])) {
    $expression = $_POST['expression'];
    $display_value = $expression; // Mantener la expresión en la pantalla superior

    // Reemplazar los símbolos amigables por operadores PHP
    $calculation = str_replace('×', '*', $expression);
    $calculation = str_replace('÷', '/', $calculation);

    // Evitar evaluar expresiones vacías o que terminen en un operador
    if (empty($calculation) || preg_match('/[+\-*\/]$/', $calculation)) {
        $error = "Expresión incompleta.";
        $result_value = 'Error';
    } else {
        // Uso de eval() - PELIGROSO en entornos reales, pero simple para este ejercicio
        // En un proyecto real, usarías un analizador sintáctico (parser)
        try {
            // Suprimir advertencias y errores temporales de la función eval()
            set_error_handler(function($errno, $errstr) {
                global $error;
                $error = "Error de sintaxis o división por cero.";
                return true; // No ejecutar el manejador de errores estándar de PHP
            });
            
            $res = eval("return $calculation;");
            restore_error_handler();

            if (!empty($error) || is_infinite($res)) {
                 $result_value = 'Error';
                 $error = "División por cero o error de sintaxis.";
            } else {
                $result_value = number_format($res, 8, '.', ''); // Limitar a 8 decimales
                // Eliminar ceros al final si no son necesarios
                $result_value = rtrim(rtrim($result_value, '0'), '.');
            }
        } catch (ParseError $e) {
            $result_value = 'Error';
            $error = "Error de sintaxis.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora con Botones PHP/JS</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; background-color: #f4f4f4; }
        .calculator { width: 300px; background-color: #333; border-radius: 10px; box-shadow: 0 0 20px rgba(0, 0, 0, 0.5); padding: 15px; }
        .screen { background-color: #555; padding: 10px; border-radius: 5px; margin-bottom: 15px; color: #fff; text-align: right; }
        .display-history { font-size: 0.8em; opacity: 0.7; height: 1.2em; }
        .display-result { font-size: 2em; height: 1.5em; overflow: hidden; }
        .keys { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        button { padding: 15px; font-size: 1.2em; border: none; border-radius: 5px; cursor: pointer; background-color: #e0e0e0; transition: background-color 0.1s; }
        .operator { background-color: #ff9500; color: white; }
        .clear { background-color: #ccc; }
        .equal { background-color: #007aff; color: white; grid-column: span 2; } /* Ocupa dos columnas */
        button:hover { background-color: #d1d1d1; }
        .operator:hover { background-color: #e68a00; }
        .equal:hover { background-color: #0056b3; }
        .error-message { color: yellow; font-size: 0.9em; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>

<div class="calculator">
    
    <div class="screen">
        <div id="display-history" class="display-history"><?php echo htmlspecialchars($display_value); ?></div>
        <div id="display-result" class="display-result"><?php echo htmlspecialchars($result_value); ?></div>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="calc-form" method="post" action="">
        <input type="hidden" name="expression" id="expression-input" value="<?php echo htmlspecialchars($display_value); ?>">
        
        <div class="keys">
            <button type="button" class="clear" onclick="clearDisplay()">AC</button>
            <button type="button" class="operator" onclick="appendInput('()')">()</button>
            <button type="button" class="operator" onclick="appendInput('%')">%</button>
            <button type="button" class="operator" onclick="appendInput('÷')">÷</button>

            <button type="button" onclick="appendInput('7')">7</button>
            <button type="button" onclick="appendInput('8')">8</button>
            <button type="button" onclick="appendInput('9')">9</button>
            <button type="button" class="operator" onclick="appendInput('×')">×</button>

            <button type="button" onclick="appendInput('4')">4</button>
            <button type="button" onclick="appendInput('5')">5</button>
            <button type="button" onclick="appendInput('6')">6</button>
            <button type="button" class="operator" onclick="appendInput('-')">-</button>

            <button type="button" onclick="appendInput('1')">1</button>
            <button type="button" onclick="appendInput('2')">2</button>
            <button type="button" onclick="appendInput('3')">3</button>
            <button type="button" class="operator" onclick="appendInput('+')">+</button>

            <button type="button" onclick="appendInput('0')">0</button>
            <button type="button" onclick="appendInput('.')">.</button>
            <button type="submit" class="equal">=</button>
        </div>
    </form>
</div>

<script>
    // JavaScript maneja la interacción en la interfaz
    
    const displayHistory = document.getElementById('display-history');
    const displayResult = document.getElementById('display-result');
    const expressionInput = document.getElementById('expression-input');

    // Inicializar la pantalla con el valor PHP, si existe un cálculo previo
    let currentExpression = expressionInput.value;
    if (currentExpression === '' && displayResult.textContent !== '0' && displayResult.textContent !== 'Error') {
        // Si hay un resultado previo (después del cálculo), usarlo para empezar una nueva operación
        currentExpression = displayResult.textContent;
        displayHistory.textContent = '';
    }

    // Función para añadir el carácter a la expresión
    function appendInput(char) {
        // Si la pantalla muestra un resultado anterior, borrarlo al iniciar una nueva operación (a menos que el carácter sea un operador)
        if (displayResult.textContent !== '0' && displayResult.textContent !== 'Error' && !currentExpression.match(/[+\-×÷]$/) && !['+', '-', '×', '÷', '%'].includes(char)) {
             clearDisplay();
        }

        // Manejar el caso especial de paréntesis
        if (char === '()') {
            // Lógica simple para cerrar o abrir paréntesis
            let openCount = (currentExpression.match(/\(/g) || []).length;
            let closeCount = (currentExpression.match(/\)/g) || []).length;
            
            if (openCount > closeCount) {
                char = ')';
            } else {
                char = '(';
            }
        }
        
        currentExpression += char;
        displayHistory.textContent = currentExpression;
        expressionInput.value = currentExpression;
    }

    // Función para limpiar la pantalla
    function clearDisplay() {
        currentExpression = '';
        displayHistory.textContent = '';
        displayResult.textContent = '0';
        expressionInput.value = '';
    }
</script>

</body>
</html>