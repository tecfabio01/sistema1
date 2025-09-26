<?php
// profile.php
require_once 'config.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// sem validação do id -> SQL Injection possível
$sql = "SELECT * FROM users WHERE id = $id LIMIT 1";
$res = $mysqli->query($sql);
$user = $res ? $res->fetch_assoc() : null;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Perfil</title></head>
<body>
<?php if ($user): ?>
  <h2><?php echo $user['nome']; // XSS se nome contiver script ?></h2>
  <p><strong>Cargo:</strong> <?php echo $user['cargo']; ?></p>
  <p><strong>Descrição:</strong><br><?php echo $user['descricao']; // ARMAZENED XSS ?></p>
<?php else: ?>
  <p>Usuário não encontrado.</p>
<?php endif; ?>

<p><a href="index.php">Voltar</a></p>
</body>
</html>
