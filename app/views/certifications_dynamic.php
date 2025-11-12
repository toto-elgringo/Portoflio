<?php
if (!function_exists('e')) {
  function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

function cat_to_slug($c){
  $c = mb_strtolower(trim((string)$c));
  $map = [
    'diplôme'=>'diplomes','diplome'=>'diplomes','diploma'=>'diplomes',
    'certification'=>'certifications','certifications'=>'certifications',
    'formation'=>'formations','formations'=>'formations','cours'=>'formations'
  ];
  return $map[$c] ?? 'certifications';
}

function csv_to_arr(string $csv): array {
  return array_values(array_unique(array_filter(array_map('trim', explode(',', $csv)))));
}

$rows = $pdo->query("SELECT * FROM certifications ORDER BY sort_order ASC, cert_date DESC")
            ->fetchAll(PDO::FETCH_ASSOC);

echo '<div class="certifications-grid">';
$ci = 0;
foreach ($rows as $r):
  $ci++;
  $catLabel = trim($r['category'] ?? '');
  $slug     = cat_to_slug($catLabel);
  $title    = trim($r['title'] ?? '');
  $desc     = trim($r['description'] ?? '');
  $stacks   = trim($r['stacks_text'] ?? '');
  $skills   = trim($r['skills_text'] ?? '');
  $img      = trim($r['image_path'] ?? '');
  $year     = !empty($r['cert_date']) ? date('Y', strtotime($r['cert_date'])) : '';
  $uid      = 'certdyn' . str_pad((string)$ci, 3, '0', STR_PAD_LEFT);

  $parts    = $desc !== '' ? preg_split('/\r?\n+/', $desc) : [];
  $cardDesc = trim($parts[1] ?? $desc);

  $skillsArr = csv_to_arr($skills);
  $stacksArr = csv_to_arr($stacks);
?>
  <article
    class="certification-card"
    data-description="<?= e($desc) ?>"
    data-verify-url="<?= e($img) ?>"
    data-skills="<?= e($skills) ?>"
    data-stacks="<?= e($stacks) ?>"
    data-category="<?= e($slug) ?>"
    data-year="<?= e($year) ?>"
  >
    <div class="card-header">
      <?php $icon = ($slug==='diplomes'?'fa-graduation-cap':($slug==='formations'?'fa-book':'fa-certificate')); ?>
      <div class="institution-logo"><i class="fas <?= e($icon) ?>"></i></div>
      <div class="card-meta">
        <span class="category"><?= e(mb_strtoupper($catLabel ?: 'Certification')) ?></span>
        <?php if ($year): ?><span class="year"><?= e($year) ?></span><?php endif; ?>
      </div>
    </div>

    <div class="card-content">
      <h3 class="certification-title"><?= e($title) ?></h3>
      <?php if ($cardDesc !== ''): ?>
        <p class="description"><?= nl2br(e($cardDesc)) ?></p>
      <?php endif; ?>

      <?php if (!empty($stacksArr)): ?>
        <div class="details">
          <?php foreach ($stacksArr as $s): ?>
            <span class="duration"><?= e($s) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="card-footer">
      <button class="view-btn" type="button" data-cert-id="<?= e($uid) ?>">
        <i class="fas fa-eye"></i> Voir détails
      </button>
    </div>

    <template id="<?= e($uid) ?>__tpl">
      <div class="modal-certification-details">
        <div class="modal-header-info">
          <div class="modal-meta">
            <span class="modal-category"><?= e(mb_strtoupper($catLabel ?: 'Certification')) ?></span>
            <?php if ($year): ?><span class="modal-year"><?= e($year) ?></span><?php endif; ?>
          </div>
        </div>

        <?php if ($desc !== ''): ?>
          <div class="modal-description">
            <h3>Description</h3>
            <p><?= nl2br(e($desc)) ?></p>
          </div>
        <?php endif; ?>

        <?php if (!empty($skillsArr)): ?>
          <div class="modal-details">
            <h3>Compétences acquises</h3>
            <ul class="details-list">
              <?php foreach ($skillsArr as $d): ?><li><?= e($d) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if (!empty($stacksArr)): ?>
          <div class="modal-details">
            <h3>Technologies &amp; Outils</h3>
            <ul class="details-list">
              <?php foreach ($stacksArr as $tool): ?><li><?= e($tool) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    </template>
  </article>
<?php endforeach; ?>
</div>

<script>
(()=>{ if(window.__dynCertHooked) return; window.__dynCertHooked = true;

  const qs  = (el,sel)=>el.querySelector(sel);
  const qst = (el,sel)=> (qs(el,sel)?.textContent||'').trim();

  function ensureOverlay(){
    let m = document.getElementById('modalOverlay');
    if (m) return m;
    m = document.createElement('div');
    m.id = 'modalOverlay';
    m.className = 'modal-overlay';
    m.innerHTML =
      '<div class="modal-content">'+
        '<div class="modal-header">'+
          '<h2 class="modal-title" id="modalTitle">Détails</h2>'+
          '<button class="modal-close" type="button" onclick="closeCertificationModal()"><i class="fas fa-times"></i></button>'+
        '</div>'+
        '<div class="modal-body" id="modalBody"></div>'+
      '</div>';
    document.body.appendChild(m);
    if(typeof window.closeCertificationModal!=='function'){
      window.closeCertificationModal = ()=>{ m.classList.remove('active'); document.body.style.overflow=''; };
    }
    return m;
  }

  document.addEventListener('click', (ev)=>{
    const btn = ev.target.closest('.certification-card .view-btn');
    if(!btn) return;
    ev.preventDefault();

    const card  = btn.closest('.certification-card');
    const id    = btn.getAttribute('data-cert-id') || 'certdyn';
    const title = qst(card, '.certification-title');
    const tpl   = card.querySelector(`template#${CSS.escape(id)}__tpl`);
    const html  = tpl ? tpl.innerHTML : '<p>Aucun détail disponible.</p>';

    // Compatibilité avec le JS public : NE PAS créer de propriétés vides
    try{
      if(typeof openCertificationModal==='function' && typeof certificationsData==='object'){
        const description = (card.dataset.description||'').trim();
        const skillsCsv   = (card.dataset.skills||'').trim();
        const stacksCsv   = (card.dataset.stacks||'').trim();

        const skills = skillsCsv ? skillsCsv.split(',').map(s=>s.trim()).filter(Boolean) : [];
        const stacks = stacksCsv ? stacksCsv.split(',').map(s=>s.trim()).filter(Boolean) : [];
        const details = [...new Set([...skills, ...stacks])];

        const payload = {
          title: title || 'Détails de la certification',
          category: qst(card,'.category') || 'CERTIFICATION',
          year: (card.dataset.year||'').trim(),
          verificationUrl: (card.dataset.verifyUrl||'').trim()
        };
        if (description) payload.description = description;
        if (details.length) payload.details = details;
        if (stacks.length)  payload.skills  = stacks;

        certificationsData[id] = payload;
        openCertificationModal(id);
        return;
      }
    }catch(_){}

    const overlay = ensureOverlay();
    const titleEl = document.getElementById('modalTitle');
    const bodyEl  = document.getElementById('modalBody');
    if(titleEl) titleEl.textContent = title || 'Détails';
    if(bodyEl)  bodyEl.innerHTML = html;
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  });
})();
</script>
