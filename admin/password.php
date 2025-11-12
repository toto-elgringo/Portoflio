<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
$error = null;
$ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $current = $_POST['current'] ?? '';
  $new1 = $_POST['new1'] ?? '';
  $new2 = $_POST['new2'] ?? '';
  if ($new1 !== $new2) $error = "Les nouveaux mots de passe ne correspondent pas.";
  elseif (strlen($new1) < 6) $error = "Le mot de passe doit contenir au moins 6 caractères.";
  else {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $_SESSION['user']['id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($current, $user['password_hash'])) $error = "Mot de passe actuel incorrect.";
    else {
      $hash = password_hash($new1, PASSWORD_BCRYPT);
      $upd = $pdo->prepare("UPDATE users SET password_hash = :h WHERE id = :id");
      $upd->execute([':h' => $hash, ':id' => $user['id']]);
      $ok = "Mot de passe mis à jour.";
    }
  }
}
$current = 'password';
include __DIR__ . '/layout_open.php';
?>
<div class="card">
  <h1>Changer le mot de passe</h1>
  <?php if ($error): ?><div class="notice warning"><?= e($error) ?></div><?php endif; ?>
  <?php if ($ok): ?><div class="notice success"><?= e($ok) ?></div><?php endif; ?>
  <form method="post"><?php csrf_field(); ?>
    <label>Mot de passe actuel</label><input type="password" name="current" required>
    <label>Nouveau mot de passe</label><input type="password" name="new1" required>
    <label>Confirmez le nouveau mot de passe</label><input type="password" name="new2" required>
    <div class="form-actions"><button class="btn btn-primary">Mettre à jour</button></div>
  </form>
</div>
<?php include __DIR__ . '/layout_close.php'; ?>