<?php

$stmt = $pdo->query("SELECT * FROM about_projects ORDER BY sort_order ASC, created_at DESC");
$rows = $stmt->fetchAll();
$idx = 0;
foreach ($rows as $r):
  $idx++;
  $id = 'pdb' . str_pad((string)$idx, 3, '0', STR_PAD_LEFT);
  $title    = trim($r['title'] ?? ('Projet ' . $idx));
  $desc     = trim($r['description'] ?? '');
  $img      = trim($r['image_path'] ?? '');
  $link     = trim($r['link_url'] ?? '');
  $duration = trim($r['duration_text'] ?? '');
  $stacks   = trim($r['stacks_text'] ?? '');
  $skills   = trim($r['skills_text'] ?? '');

  $split = function ($s) {
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    $parts = preg_split('/[\n,]+/', $s);
    $out = [];
    foreach ($parts as $p) {
      $p = trim($p);
      if ($p !== '') $out[] = $p;
    }
    return $out;
  };
  $stacksArr = $split($stacks);
  $skillsArr = $split($skills);
?>
  <button class="project-row" data-target="<?= e($id) ?>">
    <span class="label"><?= e($title) ?></span>
    <span class="arrow">›</span>
  </button>

  <div class="project-content" id="<?= e($id) ?>">
    <div class="project-grid figma-like">
      <div class="grid-left">
        <section class="field">
          <h4 class="field-title">Description:</h4>
          <?php if ($desc): ?><p class="field-text"><?= nl2br(e($desc)) ?></p><?php endif; ?>
        </section>

        <section class="field">
          <h4 class="field-title">Compétences</h4>
          <?php if (!empty($skillsArr)): ?>
            <div class="tags skills">
              <?php foreach ($skillsArr as $s): ?>
                <span class="tag tag-soft"><?= e($s) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

        <section class="field">
          <h4 class="field-title">Stacks</h4>
          <?php if (!empty($stacksArr)): ?>
            <div class="tags stacks">
              <?php foreach ($stacksArr as $s): ?>
                <span class="tag"><?= e($s) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

        <section class="field">
          <h4 class="field-title">Durée du Projet</h4>
          <?php if ($duration): ?><p class="field-text"><?= e($duration) ?></p><?php endif; ?>
        </section>

        <?php if ($link): ?>
          <a class="btn white-pill" href="<?= e($link) ?>" target="_blank" rel="noopener">Voir le Projet</a>
        <?php endif; ?>
      </div>

      <div class="grid-right">
        <div class="img"><?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($title) ?>"><?php endif; ?></div>
      </div>
    </div>
  </div>
<?php endforeach; ?>