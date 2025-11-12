<?php

function fr_month_year($sqlDate)
{
  if (!$sqlDate) return '';
  $t = strtotime($sqlDate);
  if ($t === false) return e($sqlDate);
  $months = [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'];
  $m = (int)date('n', $t);
  $y = date('Y', $t);
  return $months[$m] . ' ' . $y;
}

$stmt = $pdo->query("SELECT * FROM learning_blocks ORDER BY sort_order ASC, block_date DESC, created_at DESC");
$rows = $stmt->fetchAll();
$idx = 0;
foreach ($rows as $r):
  $idx++;
  $title = $r['title'] ?? ('Phase ' . $idx);
  $desc  = $r['description'] ?? '';
  $date  = $r['block_date'] ?? '';
  $stacks = $r['stacks_text'] ?? '';
?>
  <div class="timeline-item">
    <div class="timeline-dot"></div>
    <div class="timeline-card">
      <h3 class="phase">Phase <?= $idx ?></h3>
      <h2 class="title">
        <?= e($title) ?>
        <?php if ($date): ?><span class="duration"><?= e(fr_month_year($date)) ?></span><?php endif; ?>
      </h2>
      <?php if ($desc): ?><p class="desc"><?= nl2br(e($desc)) ?></p><?php endif; ?>
      <?php if ($stacks): ?>
        <div class="tags">
          <?php foreach (explode(',', $stacks) as $t): $t = trim($t);
            if ($t === '') continue; ?>
            <span class="tag"><?= e($t) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>