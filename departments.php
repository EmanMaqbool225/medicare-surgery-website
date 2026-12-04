<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('الأقسام الطبية والجراحية | MediCare', 'Surgical & Medical Departments | MediCare');
$departments = $pdo->query("SELECT * FROM departments ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الرعاية التخصصية المتكاملة', 'COMPREHENSIVE CLINICAL SERVICES') ?></span>
        <h1><?= t('الأقسام الطبية والجراحية والتشخيصية', 'Surgical, Medical & Diagnostic Departments') ?> (<?= count($departments) ?>)</h1>
      </div>
      <a href="appointment.php" class="btn btn-primary"><?= t('حجز موعد في أي قسم', 'Book Department Visit') ?></a>
    </div>

    <div style="display:flex; flex-direction:column; gap:2rem;">
      <?php foreach ($departments as $dept):
        $dName = $LANG === 'en' ? $dept['name_en'] : $dept['name_ar'];
        $dSum  = $LANG === 'en' ? $dept['summary_en'] : $dept['summary_ar'];
        $dProc = $LANG === 'en' ? $dept['procedures_en'] : $dept['procedures_ar'];
        $dTech = $LANG === 'en' ? $dept['tech_highlight_en'] : $dept['tech_highlight_ar'];
      ?>
        <article class="dept-wide-card" id="dept-<?= (int)$dept['id'] ?>">
          <div class="dept-wide-img">
            <img src="<?= htmlspecialchars($dept['image_url']) ?>" alt="<?= htmlspecialchars($dName) ?>" />
          </div>
          <div class="dept-wide-body">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.5rem;">
              <span class="dept-cat-pill static"><?= htmlspecialchars($dept['category']) ?></span>
              <small class="tech-tag"><?= htmlspecialchars($dTech) ?></small>
            </div>
            <h2><?= htmlspecialchars($dName) ?></h2>
            <p style="font-size:1rem; line-height:1.75;"><?= htmlspecialchars($dSum) ?></p>
            <div class="procedures-box">
              <strong><?= t('أبرز العمليات والإجراءات العلاجية:', 'Key Surgical & Clinical Procedures:') ?></strong>
              <p style="margin:0.35rem 0 0; color:var(--text-primary); font-weight:500;"><?= htmlspecialchars($dProc) ?></p>
            </div>
            <div style="margin-top:1.25rem;">
              <a href="appointment.php?dept=<?= urlencode($dName) ?>" class="btn btn-primary">
                <?= t('احجز موعد استشارة في هذا القسم', 'Schedule Consultation in This Department') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
