<?php
// login.php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $senha = $_POST['senha']; // senha em texto

    // SQL direto — vulnerável a SQL Injection
    $sql = "SELECT * FROM users WHERE nome = '$nome' AND senha = '$senha' LIMIT 1";
    $res = $mysqli->query($sql);
    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        // sessão sem regenerar id, sem flags de segurança
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Credenciais inválidas.";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if (!empty($_SESSION['msg'])) { echo "<p style='color:green'>".$_SESSION['msg']."</p>"; unset($_SESSION['msg']); } ?>
<form method="post">
  Nome: <input name="nome"><br>
  Senha: <input name="senha" type="password"><br>
  <button type="submit">Entrar</button>
</form>
<p><a href="register.php">Cadastrar novo usuário</a></p>
</body>
</html>
