<?php
// register.php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sem sanitização - vulnerável a SQL Injection
    $nome = $_POST['nome'];
    $senha = $_POST['senha']; // armazenaremos em texto (ou use md5 para simular fraca)
    $cargo = $_POST['cargo'];
    $descricao = $_POST['descricao'];

    // exemplo de "hash" fraco (opcional): $senha = md5($_POST['senha']);
    $sql = "INSERT INTO users (nome, senha, cargo, descricao) VALUES ('$nome', '$senha', '$cargo', '$descricao')";
    $res = $mysqli->query($sql);
    if ($res) {
        $_SESSION['msg'] = "Usuário cadastrado com sucesso!";
        header('Location: login.php');
        exit;
    } else {
        $error = "Erro: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cadastro</title></head>
<body>
<h2>Cadastro de Usuário</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
  Nome: <input name="nome"><br>
  Senha: <input name="senha" type="password"><br>
  Cargo: <input name="cargo"><br>
  Descrição: <textarea name="descricao"></textarea><br>
  <button type="submit">Cadastrar</button>
</form>
<p><a href="login.php">Entrar</a></p>
</body>
</html>
