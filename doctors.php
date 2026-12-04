<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('الأطباء والاستشاريون | MediCare', 'Surgeons & Consultants | MediCare');
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY experience_years DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الكادر الطبي المعتمد', 'MEDICAL FACULTY') ?></span>
        <h1><?= t('نخبة الجراحين والاستشاريين', 'Senior Surgeons & Medical Consultants') ?> (<?= count($doctors) ?>)</h1>
      </div>
    </div>

    <div class="grid-3">
      <?php foreach ($doctors as $doc):
        $docName = $LANG === 'en' ? $doc['name_en'] : $doc['name_ar'];
        $docSpec = $LANG === 'en' ? $doc['specialty_en'] : $doc['specialty_ar'];
        $docCred = $LANG === 'en' ? $doc['credentials_en'] : $doc['credentials_ar'];
        $docBio  = $LANG === 'en' ? $doc['bio_en'] : $doc['bio_ar'];
      ?>
        <article class="doctor-card">
          <div class="doc-photo-box" style="height:290px;">
            <img src="<?= htmlspecialchars($doc['avatar_url']) ?>" alt="<?= htmlspecialchars($docName) ?>" />
          </div>
          <div class="doc-body">
            <div class="doc-stats-line">
              <span>★ <?= number_format((float)$doc['rating'], 1) ?></span>
              <span><?= (int)$doc['experience_years'] ?> <?= t('سنة خبرة', 'Yrs Exp') ?> • +<?= number_format((int)$doc['surgeries_count']) ?> <?= t('حالة', 'Cases') ?></span>
            </div>
            <h3><?= htmlspecialchars($docName) ?></h3>
            <strong class="doc-spec"><?= htmlspecialchars($docSpec) ?></strong>
            <small class="doc-cred"><?= htmlspecialchars($docCred) ?></small>
            <p style="font-size:0.88rem; margin-top:0.5rem;"><?= htmlspecialchars($docBio) ?></p>
            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:0.85rem; border-top:1px solid var(--border-light); margin-top:auto;">
              <strong><?= (int)$doc['consultation_fee'] ?> <?= t('ر.س', 'SAR') ?></strong>
              <a href="appointment.php?doctor=<?= urlencode($docName) ?>" class="btn btn-primary btn-sm">
                <?= t('حجز موعد', 'Book Appointment') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
