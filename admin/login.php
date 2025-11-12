<?php
require_once __DIR__ . '/bootstrap.php';
if (isset($_SESSION['user'])) {
  header('Location: ?entity=dashboard');
  exit;
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
  $stmt->execute([':u' => $username]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username']];
    header('Location: ?entity=dashboard');
    exit;
  } else {
    $error = "Identifiants invalides.";
  }
}
$current = 'login';
include __DIR__ . '/layout_open.php';
?>
<div class="card">
  <h1>Connexion</h1>
  <?php if ($error): ?><div class="notice warning"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?php csrf_field(); ?>
    <label>Identifiant</label><input name="username" required value="<?= e($_POST['username'] ?? '') ?>">
    <label>Mot de passe</label><input name="password" type="password" required>
    <div class="form-actions"><button class="btn btn-primary">Se connecter</button><a class="btn btn-ghost" href="/">← Retour</a></div>
  </form>
</div>
<?php include __DIR__ . '/layout_close.php'; ?>