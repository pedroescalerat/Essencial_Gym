<?php
require_once __DIR__ . "/php/conexion.php";
require_once __DIR__ . "/repositories/MembresiaRepository.php";
$planes = (new MembresiaRepository($conexion))->listarPublicas();
dbClose($conexion);

$e = static fn($valor) => htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
$duracionTexto = static function (int $dias): string {
    return match ($dias) {
        30 => "1 mes",
        90 => "3 meses",
        180 => "6 meses",
        365 => "1 año",
        default => $dias . " días",
    };
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essencial Gym | Planes</title>
    <link rel="stylesheet" href="css/tailwind.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/global.css?v=essencial-20261206">
    <link rel="stylesheet" href="css/planes.css?v=essencial-20261206">
</head>
<body class="antialiased">
    <nav class="navbar">
        <a href="index.html" class="logo"><img class="logo-image" src="img/logo_essencial.jpeg" alt="Essencial Gym"></a>
        <ul class="nav-links">
            <li><a href="index.html">Inicio</a></li>
            <li><a href="planes.php" class="active">Planes</a></li>
            <li><a href="login.php" class="btn btn-outline">Iniciar sesión</a></li>
            <li><a href="registro.php" class="btn btn-primary">Inscribirse</a></li>
        </ul>
    </nav>

    <main class="plans-section">
        <h1>Nuestras membresías</h1>
        <p>Planes y precios consultados desde la base de datos.</p>

        <?php if (!$planes): ?>
            <p role="status">Todavía no hay membresías registradas en la base de datos.</p>
        <?php else: ?>
            <div class="plans-grid">
                <?php foreach ($planes as $plan): ?>
                    <article class="plan-card<?= (int)$plan["incluye_clases"] === 1 ? " featured" : "" ?>">
                        <div>
                            <h3><?= $e($plan["nombre_plan"]) ?></h3>
                            <div class="price">
                                $<?= number_format((float)$plan["precio"], 2) ?>
                                <span>MXN / <?= $e($duracionTexto((int)$plan["duracion_dias"])) ?></span>
                            </div>
                            <ul class="plan-features">
                                <li>Vigencia de <?= $e($duracionTexto((int)$plan["duracion_dias"])) ?></li>
                                <li><?= (int)$plan["incluye_clases"] === 1 ? "Incluye clases" : "No incluye clases" ?></li>
                            </ul>
                        </div>
                        <a href="registro.php?plan=<?= (int)$plan["id_membresia"] ?>"
                           class="btn <?= (int)$plan["incluye_clases"] === 1 ? "btn-primary" : "btn-outline" ?>">
                            Elegir plan
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 Essencial Gym. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
