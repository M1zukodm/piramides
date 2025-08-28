<?php
// Función para generar la pirámide (igual a Python)
function generarPiramide($size, $caracter, $alineacion)
{
    $output = '';
    for ($i = $size; $i > 0; $i--) {
        $espacios = '';

        if ($alineacion == 'centro') {
            // piramide() en Python → 1 espacio por nivel
            $espacios = str_repeat(' ', ($size - $i));
        } elseif ($alineacion == 'derecha') {
            // piramide_derecha() en Python → 2 espacios por nivel
            $espacios = str_repeat(' ', ($size - $i) * 2);
        } elseif ($alineacion == 'izquierda') {
            // piramide_izquierda() en Python → sin espacios
            $espacios = '';
        }

        // Crear la fila: carácter + un espacio como en "* "
        $caracteres = str_repeat(htmlspecialchars($caracter) . ' ', $i);
        $output .= '<div class="fila">' . $espacios . $caracteres . '</div>';
    }
    return $output;
}

// Procesar el formulario
$resultado = '';
$size = 0;
$caracter = '*';
$alineacion = 'izquierda';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entrada = trim($_POST['size'] ?? '');
    $caracter = trim($_POST['caracter'] ?? '*');
    $alineacion = $_POST['alineacion'] ?? 'izquierda';

    if ($caracter == '') $caracter = '*';
    $caracter = substr($caracter, 0, 1);

    if (strtolower($entrada) == 'terminar' || strtolower($entrada) == 'fin' || $entrada == '0') {
        // Agregamos id="auto-hide" al mensaje de éxito
        $resultado = '<div id="auto-hide" class="mensaje">Gracias por probar mi código</div>';
    } else {
        if (ctype_digit($entrada) && (int)$entrada > 0) {
            $size = (int)$entrada;
            $piramideHTML = generarPiramide($size, $caracter, $alineacion);
            $resultado = '<div class="resultado-container"><h2>Resultado:</h2><div class="piramide">' . $piramideHTML . '</div></div>';
        } else {
            // Agregamos id="auto-hide" al mensaje de error
            $resultado = '<div id="auto-hide" class="error">Debes ingresar un número entero positivo.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Generador de Pirámides</title>
    <link rel="shortcut icon" href="logo.png" type="image/png">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div class="container">
        <h1>Generador de Pirámides</h1>
        <p class="description">Personaliza tu pirámide con diferentes caracteres y alineaciones</p>

        <form method="POST" action="">
            <div class="input-group">
                <label for="size">Tamaño de la pirámide:</label>
                <input type="text" id="size" name="size" placeholder="Ejemplo: 5" required autofocus
                    value="<?php echo isset($_POST['size']) ? htmlspecialchars($_POST['size']) : ''; ?>">
            </div>

            <div class="input-group">
                <label for="caracter">Carácter para la pirámide:</label>
                <input type="text" id="caracter" name="caracter" placeholder="Ejemplo: *" maxlength="1"
                    value="<?php echo isset($_POST['caracter']) ? htmlspecialchars($_POST['caracter']) : '*'; ?>">
            </div>

            <div class="input-group">
                <label>Alineación:</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" id="izquierda" name="alineacion" value="izquierda"
                            <?php echo (!isset($_POST['alineacion']) || (isset($_POST['alineacion']) && $_POST['alineacion'] == 'izquierda')) ? 'checked' : ''; ?>>
                        Izquierda
                    </label>
                    <label class="radio-option">
                        <input type="radio" id="centro" name="alineacion" value="centro"
                            <?php echo (isset($_POST['alineacion']) && $_POST['alineacion'] == 'centro') ? 'checked' : ''; ?>>
                        Centro
                    </label>
                    <label class="radio-option">
                        <input type="radio" id="derecha" name="alineacion" value="derecha"
                            <?php echo (isset($_POST['alineacion']) && $_POST['alineacion'] == 'derecha') ? 'checked' : ''; ?>>
                        Derecha
                    </label>
                </div>
            </div>

            <button type="submit">Generar Pirámide</button>
        </form>

        <?php if (!empty($resultado)) echo $resultado; ?>
    </div>
</body>

<script>
    // Ocultar automáticamente los mensajes después de 5 segundos
    document.addEventListener('DOMContentLoaded', function() {
        const autoHideElement = document.getElementById('auto-hide');

        if (autoHideElement) {
            setTimeout(function() {
                autoHideElement.classList.add('hide');

                // Eliminar completamente el elemento después de la animación
                setTimeout(function() {
                    if (autoHideElement.parentNode) {
                        autoHideElement.parentNode.removeChild(autoHideElement);
                    }
                }, 500); // Tiempo que dura la animación CSS
            }, 2500); // 5 segundos
        }
    });
</script>

</html>