<?php

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/pedidos.php';

$token = trim($_GET['token'] ?? '');
$proveedor = $_GET['proveedor'] ?? '';
$pedido = preg_match('/^[a-f0-9]{32}$/', $token) ? obtenerPedidoPorToken($conexion, $token) : null;
$nombres = ['stripe' => 'Stripe', 'mercadopago' => 'Mercado Pago'];
$marca = $nombres[$proveedor] ?? 'la pasarela';

function h($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pago de prueba | AGPR</title>
    <link rel="icon" href="img/isotipo.png?v=logo-alpha-2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        body { background: #101012; }
        .sandbox { width: min(640px, calc(100% - 32px)); margin: 40px auto 64px; }
        .sandbox-tarjeta { background: #18181b; border: 1px solid #34343a; border-radius: 16px; padding: 24px; }
        .sandbox h1 { margin: 8px 0; }
        .sandbox p, .sandbox li { color: #d0d0d4; }
        .sandbox-acciones { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
        .sandbox-acciones button { border: 0; border-radius: 8px; padding: 12px 16px; font-weight: 700; cursor: pointer; }
        .sandbox-ok { background: #e32735; color: #fff; }
        .sandbox-pendiente { background: #2a2a30; color: #fff; }
        .sandbox-fallo { background: transparent; color: #ff8d93; border: 1px solid #7a3036 !important; }
    </style>
</head>
<body>
<main class="sandbox">
    <a class="marca" href="index.php"><img class="logo" src="img/logo.png?v=logo-alpha-2" alt="AGPR"></a>
    <section class="sandbox-tarjeta">
        <?php if (!$pedido): ?>
            <h1>No encontramos el pedido</h1>
            <p><a href="checkout.php">Volver al checkout</a></p>
        <?php else: ?>
            <span class="seccion-etiqueta">MODO DE PRUEBA · <?= h($marca) ?></span>
            <h1><?= h($pedido['folio']) ?></h1>
            <p>
                Las llaves de <?= h($marca) ?> todavía no están en el entorno,
                así que este paso local sustituye a la página hospedada.
                Con las llaves configuradas, el mismo botón abre el checkout real.
            </p>
            <p>Total <strong>$<?= number_format((float) $pedido['total'], 0) ?> MXN</strong></p>
            <ul>
                <?php foreach ($pedido['items'] as $item): ?>
                    <li><?= (int) $item['cantidad'] ?> × <?= h($item['nombre']) ?></li>
                <?php endforeach; ?>
            </ul>
            <form class="sandbox-acciones" method="post" action="api/pago-retorno.php">
                <input type="hidden" name="token" value="<?= h($token) ?>">
                <input type="hidden" name="proveedor" value="<?= h($proveedor) ?>">
                <button class="sandbox-ok" name="resultado" value="exito" type="submit">Pagar y continuar</button>
                <button class="sandbox-pendiente" name="resultado" value="pendiente" type="submit">Dejar pendiente</button>
                <button class="sandbox-fallo" name="resultado" value="fallo" type="submit">Simular rechazo</button>
            </form>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
