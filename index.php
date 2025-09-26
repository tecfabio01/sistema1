<?php
// index.php
session_start();
require_once 'config.php';

// Se logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Início</title></head>
<body>
<?php if (!empty($_SESSION['user_nome'])): ?>
  <p>Olá, <?php echo $_SESSION['user_nome']; ?>! <a href="?logout=1">Sair</a></p>
<?php else: ?>
  <p><a href="login.php">Login</a> | <a href="register.php">Cadastrar</a></p>
<?php endif; ?>

<h3>Pesquisar usuário</h3>
<form action="search.php" method="get">
  Nome: <input name="q">
  <button type="submit">Pesquisar</button>
</form>

<p><a href="profile.php?id=<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; ?>">Meu perfil</a></p>
</body>
</html>
