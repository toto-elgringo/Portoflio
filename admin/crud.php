<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
$entities = require __DIR__ . '/entities.php';
$table = $_GET['table'] ?? '';
if (!isset($entities[$table])) {
  http_response_code(404);
  die('Table inconnue.');
}
$meta = $entities[$table];
$pk = $meta['pk'] ?? 'id';
$fields = $meta['fields'];
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

function handle_upload($field, $file)
{
  $dir = ($field['upload'] ?? null) === 'videos' ? UPLOAD_DIR_VIDEOS : UPLOAD_DIR_IMAGES;
  if (!is_dir($dir)) {
    @mkdir($dir, 0777, true);
  }
  $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
  $dest = $dir . '/' . $name;
  if (!move_uploaded_file($file['tmp_name'], $dest)) {
    return [null, 'Échec de l\'upload'];
  }
  $rel = str_replace(PUBLIC_DIR, '', $dest);
  $rel = str_replace('\\', '/', $rel);
  return [$rel, null];
}
$info = null;
$error = null;

if ($action === 'delete' && $id) {
  csrf_check();
  $stmt = $pdo->prepare("DELETE FROM $table WHERE $pk = :id");
  $stmt->execute([':id' => $id]);
  header("Location: ?entity=crud&table=$table");
  exit;
}

if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $data = [];
  foreach ($fields as $name => $f) {
    if (($f['type'] ?? '') === 'file') {
      if (!empty($_FILES[$name]['name'])) {
        [$path, $err] = handle_upload($f, $_FILES[$name]);
        if ($err) {
          $error = $err;
        } else {
          $data[$name] = $path;
        }
      } else {
        $data[$name] = $_POST['__keep_' . $name] ?? null;
      }
    } else {
      $val = $_POST[$name] ?? null;
      if (($f['type'] ?? '') === 'number' && $val !== '') $val = (int)$val;
      $data[$name] = $val;
    }
  }
  if ($id) {
    $params = [];
    $sets = [];
    foreach ($data as $k => $v) {
      $sets[] = "$k=:$k";
      $params[":$k"] = $v;
    }
    $params[':id'] = $id;
    $pdo->prepare("UPDATE $table SET " . implode(',', $sets) . " WHERE $pk=:id")->execute($params);
  } else {
    $cols = implode(',', array_keys($data));
    $vals = ':' . implode(',:', array_keys($data));
    $stmt = $pdo->prepare("INSERT INTO $table ($cols) VALUES ($vals)");
    $params = [];
    foreach ($data as $k => $v) {
      $params[":$k"] = $v;
    }
    $stmt->execute($params);
    $id = (int)$pdo->lastInsertId();
  }
  header("Location: ?entity=crud&table=$table");
  exit;
}

$row = null;
if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM $table WHERE $pk=:id");
  $stmt->execute([':id' => $id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
}

$current = 'crud';
include __DIR__ . '/layout_open.php';
?>
<div class="header">
  <h1><?= e($meta['label']) ?></h1>
  <div><a class="btn btn-primary" href="?entity=crud&table=<?= e($table) ?>&action=edit">+ Créer</a><a class="btn btn-ghost" href="?entity=dashboard">← Dashboard</a></div>
</div>
<?php if ($error): ?><div class="notice warning"><?= e($error) ?></div><?php endif; ?>

<?php if ($action === 'list'): ?>
  <?php $stmt = $pdo->query("SELECT * FROM $table ORDER BY sort_order ASC, created_at DESC");
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>
  <div class="card">
    <h2>Liste</h2>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <?php foreach ($fields as $name => $f): ?><th><?= e($f['label'] ?? $name) ?></th><?php endforeach; ?><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?><tr>
            <td><?= (int)$r[$pk] ?></td>
            <?php foreach ($fields as $name => $f): ?><td><?php if (($f['type'] ?? '') === 'file' && !empty($r[$name])): ?><a class="badge" target="_blank" href="<?= e($r[$name]) ?>">Voir</a><?php else: ?><?= e(is_string($r[$name] ?? '') ? (mb_strlen($r[$name]) > 80 ? mb_substr($r[$name], 0, 80) . '…' : $r[$name]) : $r[$name]) ?><?php endif; ?></td><?php endforeach; ?>
            <td class="actions"><a class="btn btn-ghost" href="?entity=crud&table=<?= e($table) ?>&action=edit&id=<?= (int)$r[$pk] ?>">✏️ Modifier</a>
              <form method="post" action="?entity=crud&table=<?= e($table) ?>&action=delete&id=<?= (int)$r[$pk] ?>" style="display:inline" onsubmit="return confirm('Supprimer cet élément ?');"><?php csrf_field(); ?><button class="btn btn-danger">🗑️ Supprimer</button></form>
            </td>
          </tr><?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="card">
    <h2><?= $id ? 'Modifier' : 'Créer' ?></h2>
    <form method="post" enctype="multipart/form-data" action="?entity=crud&table=<?= e($table) ?>&action=save<?= $id ? '&id=' . (int)$id : '' ?>"><?php csrf_field(); ?>
      <div class="grid"><?php foreach ($fields as $name => $f): $val = $row[$name] ?? ($f['default'] ?? '');
                          $type = $f['type'] ?? 'text'; ?>
          <div class="col-12"><label><?= e($f['label'] ?? $name) ?></label>
            <?php if ($type === 'textarea'): ?><textarea name="<?= e($name) ?>" rows="4"><?= e($val) ?></textarea>
            <?php elseif ($type === 'select'): ?><select name="<?= e($name) ?>"><?php foreach (($f['options'] ?? []) as $opt): ?><option value="<?= e($opt) ?>" <?= ($val === $opt) ? 'selected' : '' ?>><?= e(ucfirst($opt)) ?></option><?php endforeach; ?></select>
              <?php elseif ($type === 'file'): ?><?php if (!empty($val)): ?><div class="notice"><a class="badge" target="_blank" href="<?= e($val) ?>">Fichier actuel</a></div><input type="hidden" name="__keep_<?= e($name) ?>" value="<?= e($val) ?>"><?php endif; ?><input type="file" name="<?= e($name) ?>" <?= isset($f['accept']) ? 'accept="' . e($f['accept']) . '"' : '' ?>>
          <?php else: ?><input type="<?= e($type) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" <?= !empty($f['required']) ? 'required' : '' ?>><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="form-actions"><button class="btn btn-primary"><?= $id ? 'Enregistrer' : 'Créer' ?></button><a class="btn btn-ghost" href="?entity=crud&table=<?= e($table) ?>">Annuler</a></div>
    </form>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/layout_close.php'; ?>