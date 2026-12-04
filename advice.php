<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('موسوعة النصائح والإرشادات الطبية | MediCare', 'Clinical & Surgical Advice Encyclopedia | MediCare');
$articles = $pdo->query("SELECT * FROM medical_articles ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('التثقيف الصحي المعتمد', 'EVIDENCE-BASED CLINICAL GUIDANCE') ?></span>
        <h1><?= t('موسوعة النصائح الطبية والجراحية الشاملة', 'Comprehensive Medical & Surgical Recovery Guides') ?></h1>
      </div>
      <a href="appointment.php" class="btn btn-primary"><?= t('استشر طبيبك المختص', 'Ask a Specialist') ?></a>
    </div>

    <div style="display:flex; flex-direction:column; gap:2.25rem;">
      <?php foreach ($articles as $art):
        $aTitle = $LANG === 'en' ? $art['title_en'] : $art['title_ar'];
        $aCat   = $LANG === 'en' ? $art['category_en'] : $art['category_ar'];
        $aEx    = $LANG === 'en' ? $art['excerpt_en'] : $art['excerpt_ar'];
        $aTips  = $LANG === 'en' ? $art['tips_en'] : $art['tips_ar'];
      ?>
        <article class="dept-wide-card" id="art-<?= (int)$art['id'] ?>">
          <div class="dept-wide-img">
            <img src="<?= htmlspecialchars($art['image_url']) ?>" alt="<?= htmlspecialchars($aTitle) ?>" />
          </div>
          <div class="dept-wide-body">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.5rem;">
              <span class="dept-cat-pill static"><?= htmlspecialchars($aCat) ?></span>
              <small class="tech-tag"><?= htmlspecialchars($art['author_name']) ?> • <?= (int)$art['read_minutes'] ?> <?= t('دقائق قراءة', 'min read') ?></small>
            </div>
            <h2><?= htmlspecialchars($aTitle) ?></h2>
            <p style="font-size:1rem;"><?= htmlspecialchars($aEx) ?></p>
            <div class="procedures-box" style="background:var(--bg-clinical-tint); border-color:#99f6e4;">
              <strong style="color:var(--accent-teal); display:block; margin-bottom:0.5rem;">
                <?= t('التوصيات الطبية المعتمدة خطوة بخطوة:', 'Step-by-Step Clinical Recommendations:') ?>
              </strong>
              <div style="line-height:1.85; color:var(--text-primary);"><?= nl2br(htmlspecialchars($aTips)) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
