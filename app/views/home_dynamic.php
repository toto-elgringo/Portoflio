<?php

$stmt = $pdo->query("SELECT * FROM home_sections ORDER BY sort_order ASC, created_at DESC");
$rows = $stmt->fetchAll();
$idx = 0;
foreach ($rows as $r):
  $idx++;
  $isEven = $idx % 2 === 0;
  $layoutClass = $isEven ? 'layout-even dark-left light-right' : 'layout-odd light-left dark-right';

  $title = trim($r['title'] ?? '');
  $desc  = trim($r['description'] ?? '');
  $img   = trim($r['image_path'] ?? '');
  $vid   = trim($r['video_path'] ?? '');
  $link  = trim($r['link_url'] ?? '#');

  $soRaw = $r['sort_order'] ?? null;
  $so    = is_numeric($soRaw) ? (int)$soRaw : null;
  $num   = $so !== null ? $so : $idx;
  $numStr = str_pad((string)$num, 2, '0', STR_PAD_LEFT);
?>
  <section class="section <?= e($layoutClass) ?>"
    data-project-link="<?= e($link) ?>"
    data-project-title="<?= e($title) ?>"
    data-project-desc="<?= e($desc) ?>"
    data-project-image="<?= e($img) ?>" data-project-duration="<?= e($r["duration_text"] ?? "") ?>" data-project-stacks="<?= e($r["stacks_text"] ?? "") ?>" data-project-skills="<?= e($r["skills_text"] ?? "") ?>" data-project-video="<?= e($r["video_path"] ?? "") ?>">
    <?php if ($isEven): ?>
      <div class="col big">
        <div class="mask"><img class="bg" src="<?= e($img) ?>" alt="<?= e($title) ?>"></div>
      </div>
      <div class="col small">
        <div class="thumb">
          <?php if ($vid): ?><video autoplay loop muted playsinline src="<?= e($vid) ?>"></video>
          <?php elseif ($img): ?><img src="<?= e($img) ?>" alt="<?= e($title) ?>"><?php endif; ?>
        </div>
        <div class="label-line"><span class="label"><?= e($title) ?></span><span class="num"><?= e($numStr) ?></span></div>
      </div>
    <?php else: ?>
      <div class="col small">
        <div class="thumb">
          <?php if ($vid): ?><video autoplay loop muted playsinline src="<?= e($vid) ?>"></video>
          <?php elseif ($img): ?><img src="<?= e($img) ?>" alt="<?= e($title) ?>"><?php endif; ?>
        </div>
        <div class="label-line"><span class="label"><?= e($title) ?></span><span class="num"><?= e($numStr) ?></span></div>
      </div>
      <div class="col big">
        <div class="mask"><img class="bg" src="<?= e($img) ?>" alt="<?= e($title) ?>"></div>
      </div>
    <?php endif; ?>
  </section>
<?php endforeach; ?>