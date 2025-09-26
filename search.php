<?php
// search.php
require_once 'config.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';

// query sem prepared statements -> SQL Injection
$sql = "SELECT * FROM users WHERE nome LIKE '%$q%'";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Resultados</title></head>
<body>
<h2>Resultados para: <?php echo $q; // REFLECTED XSS ?></h2>

<?php if ($res && $res->num_rows > 0): ?>
  <ul>
  <?php while ($row = $res->fetch_assoc()): ?>
    <li>
      <a href="profile.php?id=<?php echo $row['id']; ?>"><?php echo $row['nome']; ?></a>
      - <?php echo $row['cargo']; ?>
    </li>
  <?php endwhile; ?>
  </ul>
<?php else: ?>
  <p>Nenhum usuário encontrado.</p>
<?php endif; ?>

<p><a href="index.php">Voltar</a></p>
</body>
</html>
