<?php
declare(strict_types=1);

// Configuración segura de la sesión. En hosting HTTPS, la cookie será Secure.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/clases/Prestamo.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dinero(float $valor): string
{
    return '$' . number_format($valor, 2, '.', ',');
}

$montoIngresado = '';
$tasaIngresada = '16.00';
$plazoIngresado = '';
$errores = [];
$resumen = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montoIngresado = trim((string)($_POST['monto'] ?? ''));
    $tasaIngresada = trim((string)($_POST['tasa'] ?? ''));
    $plazoIngresado = trim((string)($_POST['plazo'] ?? ''));
    $token = (string)($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errores[] = 'La solicitud no pudo verificarse. Actualiza la página e inténtalo nuevamente.';
    }

    if ($montoIngresado === '' || !is_numeric($montoIngresado)) {
        $errores[] = 'Ingresa un monto válido.';
    } elseif ((float)$montoIngresado <= 0 || (float)$montoIngresado > 1000000000) {
        $errores[] = 'El monto debe ser mayor que 0 y no superar 1,000,000,000.';
    }

    if ($tasaIngresada === '' || !is_numeric($tasaIngresada)) {
        $errores[] = 'Ingresa una tasa de interés válida.';
    } elseif ((float)$tasaIngresada < 0 || (float)$tasaIngresada > 100) {
        $errores[] = 'La tasa de interés debe estar entre 0 y 100%.';
    }

    if ($plazoIngresado === '' || filter_var($plazoIngresado, FILTER_VALIDATE_INT) === false) {
        $errores[] = 'El plazo debe ser un número entero de meses.';
    } elseif ((int)$plazoIngresado < 1 || (int)$plazoIngresado > 600) {
        $errores[] = 'El plazo debe estar entre 1 y 600 meses.';
    }

    if (!$errores) {
        try {
            $prestamo = new Prestamo(
                (float)$montoIngresado,
                (float)$tasaIngresada,
                (int)$plazoIngresado
            );
            $resumen = $prestamo->obtenerResumen();
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Calculadora de préstamos con interés simple desarrollada en PHP y Programación Orientada a Objetos.">
    <title>Calculadora de Préstamos | Financia+</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="topbar">
    <a class="marca" href="index.php" aria-label="Financia+, inicio">
        <span class="marca-icono">F+</span>
        <span>Financia<span class="marca-clara">+</span></span>
    </a>
    <span class="etiqueta-header">Calculadora financiera</span>
</header>

<main class="contenedor">
    <section class="presentacion">
        <div class="texto-presentacion">
            <span class="sobrelinea">PLANIFICA CON CLARIDAD</span>
            <h1>Calcula tu préstamo<br><span>de forma sencilla.</span></h1>
            <p>Conoce el interés, el valor total y tu cuota mensual aproximada antes de tomar una decisión.</p>
            <div class="nota-seguridad"><span class="punto"></span> Cálculo referencial con interés simple</div>
        </div>

        <section class="panel" aria-labelledby="titulo-formulario">
            <div class="panel-titulo">
                <div>
                    <span class="sobrelinea">SIMULADOR</span>
                    <h2 id="titulo-formulario">Datos del préstamo</h2>
                </div>
                <span class="icono-panel" aria-hidden="true">▤</span>
            </div>

            <?php if ($errores): ?>
                <div class="alerta" role="alert">
                    <strong>Revisa la información:</strong>
                    <ul>
                        <?php foreach ($errores as $error): ?>
                            <li><?= escapar($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">

                <label for="monto">Monto del préstamo</label>
                <div class="campo-con-icono">
                    <span aria-hidden="true">$</span>
                    <input id="monto" name="monto" type="number" min="0.01" max="1000000000"
                           step="0.01" placeholder="Ej. 5000.00"
                           value="<?= escapar($montoIngresado) ?>" required>
                </div>

                <label for="tasa">Tasa de interés anual</label>
                <div class="campo-con-icono">
                    <span aria-hidden="true">%</span>
                    <input id="tasa" name="tasa" type="number" min="0" max="100"
                           step="0.01" value="<?= escapar($tasaIngresada) ?>" required>
                </div>
                <small class="ayuda">Tasa referencial sugerida: entre 15.60% y 16.77% anual.</small>

                <label for="plazo">Plazo del préstamo</label>
                <div class="campo-con-icono">
                    <span aria-hidden="true">◷</span>
                    <input id="plazo" name="plazo" type="number" min="1" max="600"
                           step="1" placeholder="Ej. 24 meses"
                           value="<?= escapar($plazoIngresado) ?>" required>
                </div>

                <button type="submit">Calcular préstamo <span aria-hidden="true">→</span></button>
            </form>
            <p class="privacidad">Los datos se procesan para realizar el cálculo y no se almacenan en una base de datos.</p>
        </section>
    </section>

    <?php if ($resumen !== null): ?>
    <section class="resultados" aria-live="polite">
        <div class="resultado-encabezado">
            <div>
                <span class="sobrelinea">RESUMEN DE TU SIMULACIÓN</span>
                <h2>Estos son tus resultados</h2>
            </div>
            <span class="estado">Cálculo realizado</span>
        </div>
        <div class="tarjetas">
            <article class="tarjeta">
                <span class="tarjeta-label">Monto solicitado</span>
                <strong><?= dinero($resumen['monto']) ?></strong>
                <span class="tarjeta-detalle">Capital inicial</span>
            </article>
            <article class="tarjeta">
                <span class="tarjeta-label">Interés generado</span>
                <strong><?= dinero($resumen['interes']) ?></strong>
                <span class="tarjeta-detalle">Interés simple</span>
            </article>
            <article class="tarjeta tarjeta-destacada">
                <span class="tarjeta-label">Total a pagar</span>
                <strong><?= dinero($resumen['total']) ?></strong>
                <span class="tarjeta-detalle">Capital + interés</span>
            </article>
            <article class="tarjeta">
                <span class="tarjeta-label">Cuota mensual aproximada</span>
                <strong><?= dinero($resumen['cuota']) ?></strong>
                <span class="tarjeta-detalle">Durante <?= (int)$resumen['plazo'] ?> meses</span>
            </article>
        </div>
        <p class="disclaimer">Este simulador ofrece una estimación académica mediante interés simple. No incluye seguros, comisiones, impuestos ni otros cargos que una entidad financiera pudiera aplicar.</p>
    </section>
    <?php endif; ?>

    <section class="informacion">
        <div class="informacion-icono">i</div>
        <div>
            <h3>¿Cómo se realiza el cálculo?</h3>
            <p>Se calcula el interés multiplicando el capital por la tasa anual y por el tiempo expresado en años. Luego, el interés se suma al capital y el total se divide para el número de meses.</p>
        </div>
    </section>
</main>

<footer>
    <p>Financia+ · Proyecto académico desarrollado con PHP y Programación Orientada a Objetos.</p>
</footer>
</body>
</html>
