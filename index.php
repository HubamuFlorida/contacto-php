<?php
// Formulario de contacto con validación en servidor y MySQL (PDO).
require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $ex) {
    die('No se pudo conectar a la base de datos. Revisa config.php y que hayas importado schema.sql.');
}

$aviso = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre && $email && $mensaje) {
        $stmt = $pdo->prepare('INSERT INTO mensajes (nombre, email, mensaje) VALUES (?, ?, ?)');
        $stmt->execute([$nombre, $email, $mensaje]);
        $aviso = 'Mensaje enviado correctamente.';
    } else {
        $aviso = 'Revisa los campos: todos son obligatorios y el email debe ser válido.';
        $error = true;
    }
}

$mensajes = $pdo->query('SELECT nombre, email, mensaje, fecha FROM mensajes ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contacto</title>
<style>
body{font-family:system-ui,sans-serif;background:#f7f7f5;color:#1c1c1a;margin:0}
main{max-width:520px;margin:0 auto;padding:24px 16px}
input,textarea{width:100%;box-sizing:border-box;padding:10px;margin:6px 0 14px;border:1px solid #ccc;border-radius:8px;font:inherit}
button{padding:10px 18px;border:0;border-radius:8px;background:#3b5bdb;color:#fff;font:inherit;cursor:pointer}
.ok{color:#2b8a3e}.err{color:#c92a2a}
.msg{border-bottom:1px solid #ddd;padding:10px 0}.msg small{color:#888}
</style>
</head>
<body>
<main>
  <h1>Contacto</h1>
  <?php if ($aviso): ?><p class="<?= $error ? 'err' : 'ok' ?>"><?= e($aviso) ?></p><?php endif; ?>
  <form method="post">
    <label>Nombre<input name="nombre" required></label>
    <label>Email<input name="email" type="email" required></label>
    <label>Mensaje<textarea name="mensaje" rows="4" required></textarea></label>
    <button type="submit">Enviar</button>
  </form>

  <h2>Últimos mensajes</h2>
  <?php foreach ($mensajes as $m): ?>
    <div class="msg"><strong><?= e($m['nombre']) ?></strong> <small><?= e($m['email']) ?> · <?= e($m['fecha']) ?></small>
    <p><?= nl2br(e($m['mensaje'])) ?></p></div>
  <?php endforeach; ?>
  <?php if (!$mensajes): ?><p>Aún no hay mensajes.</p><?php endif; ?>
</main>
</body>
</html>
