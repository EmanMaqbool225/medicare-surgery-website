<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('MediCare | المركز الطبي والجراحي المتخصص', 'MediCare | Advanced Surgical & Medical Center');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4500');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$departments = $pdo->query("SELECT * FROM departments ORDER BY id ASC LIMIT 6")->fetchAll();
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY id ASC LIMIT 4")->fetchAll();
$articles = $pdo->query("SELECT * FROM medical_articles ORDER BY id ASC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. 10-SLIDE AUTO-ROTATING MEDICAL & SURGERY HERO SHOWCASE (Zero Arrows, Clean Line Dots) -->
<section class="med-hero-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-viewport" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBadge = $LANG === 'en' ? $slide['badge_en'] : $slide['badge_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-image" />
        <div class="clinical-scrim"></div>
        <div class="hero-content-layer">
          <div class="container-ultra">
            <div class="hero-copy-box">
              <span class="clinical-badge"><?= htmlspecialchars($sBadge) ?></span>
              <h1><?= htmlspecialchars($sTitle) ?></h1>
              <p><?= htmlspecialchars($sSub) ?></p>
              <div class="hero-cta-row">
                <a href="<?= htmlspecialchars($slide['button_link'] ?: 'appointment.php') ?>" class="btn btn-primary btn-lg">
                  <?= htmlspecialchars($sBtn) ?>
                </a>
                <a href="advice.php" class="btn btn-glass btn-lg">
                  <?= t('تصفح النصائح الطبية والجراحية', 'Explore Clinical Guides') ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Minimalist Line Indicators Only (Zero Arrows) -->
    <div class="hero-line-dots" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="line-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2. CLINICAL EXCELLENCE & ACCREDITATION METRICS -->
<section class="metrics-strip">
  <div class="container-ultra">
    <div class="metrics-grid-4">
      <div class="metric-card">
        <strong>18,500+</strong>
        <span><?= t('عملية جراحية ناجحة بالمنظار والمجهر', 'Successful Minimally Invasive Surgeries') ?></span>
      </div>
      <div class="metric-card">
        <strong>99.6%</strong>
        <span><?= t('معدل أمان العمليات ومكافحة العدوى', 'Surgical Safety & Sterilization Score') ?></span>
      </div>
      <div class="metric-card">
        <strong>45+</strong>
        <span><?= t('استشاري وجراح معتمد دولياً', 'Board-Certified Senior Consultants') ?></span>
      </div>
      <div class="metric-card">
        <strong>24 / 7</strong>
        <span><?= t('طوارئ جراحية وعناية مركزة متكاملة', 'Round-the-Clock Surgical Critical Care') ?></span>
      </div>
    </div>
  </div>
</section>

<!-- 3. SURGICAL & MEDICAL DEPARTMENTS DIRECTORY (6 FEATURED) -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('التخصصات الطبية والجراحية', 'SPECIALIZED CENTERS OF EXCELLENCE') ?></span>
        <h2><?= t('الأقسام الجراحية والتشخيصية المتقدمة', 'Advanced Surgical & Clinical Departments') ?></h2>
      </div>
      <a href="departments.php" class="btn btn-outline"><?= t('عرض جميع الأقسام (8)', 'View All 8 Departments') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($departments as $dept):
        $dName = $LANG === 'en' ? $dept['name_en'] : $dept['name_ar'];
        $dSum  = $LANG === 'en' ? $dept['summary_en'] : $dept['summary_ar'];
        $dTech = $LANG === 'en' ? $dept['tech_highlight_en'] : $dept['tech_highlight_ar'];
      ?>
        <article class="clinical-card">
          <div class="card-img-box">
            <img src="<?= htmlspecialchars($dept['image_url']) ?>" alt="<?= htmlspecialchars($dName) ?>" loading="lazy" />
            <span class="dept-cat-pill"><?= htmlspecialchars($dept['category']) ?></span>
          </div>
          <div class="card-body">
            <small class="tech-tag"><?= htmlspecialchars($dTech) ?></small>
            <h3><?= htmlspecialchars($dName) ?></h3>
            <p><?= htmlspecialchars($dSum) ?></p>
            <div class="card-footer-row">
              <a href="departments.php#dept-<?= (int)$dept['id'] ?>" class="text-link"><?= t('تفاصيل الإجراءات', 'Procedures') ?></a>
              <a href="appointment.php?dept=<?= urlencode($dName) ?>" class="btn btn-primary btn-xs"><?= t('احجز الآن', 'Book Visit') ?></a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. SENIOR SURGEONS & CONSULTANTS -->
<section class="section-padded bg-clinical-tint">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الكادر الطبي والاستشاري', 'BOARD-CERTIFIED MEDICAL TEAM') ?></span>
        <h2><?= t('نخبة الجراحين والاستشاريين في المركز', 'Meet Our Senior Surgeons & Specialists') ?></h2>
      </div>
      <a href="doctors.php" class="btn btn-outline"><?= t('دليل الأطباء الكامل', 'View All Consultants') ?></a>
    </div>

    <div class="doctors-grid-4">
      <?php foreach ($doctors as $doc):
        $docName = $LANG === 'en' ? $doc['name_en'] : $doc['name_ar'];
        $docSpec = $LANG === 'en' ? $doc['specialty_en'] : $doc['specialty_ar'];
        $docCred = $LANG === 'en' ? $doc['credentials_en'] : $doc['credentials_ar'];
      ?>
        <article class="doctor-card">
          <div class="doc-photo-box">
            <img src="<?= htmlspecialchars($doc['avatar_url']) ?>" alt="<?= htmlspecialchars($docName) ?>" loading="lazy" />
          </div>
          <div class="doc-body">
            <div class="doc-stats-line">
              <span>★ <?= number_format((float)$doc['rating'], 1) ?></span>
              <span><?= (int)$doc['experience_years'] ?> <?= t('سنة خبرة', 'Yrs Exp') ?></span>
            </div>
            <h3><?= htmlspecialchars($docName) ?></h3>
            <strong class="doc-spec"><?= htmlspecialchars($docSpec) ?></strong>
            <small class="doc-cred"><?= htmlspecialchars($docCred) ?></small>
            <a href="appointment.php?doctor=<?= urlencode($docName) ?>" class="btn btn-primary btn-block btn-sm" style="margin-top:auto;">
              <?= t('حجز استشارة طبية', 'Book Consultation') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. EVIDENCE-BASED MEDICAL & SURGICAL ADVICE GUIDES -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('التثقيف الصحي والوقاية', 'CLINICAL KNOWLEDGE BASE') ?></span>
        <h2><?= t('نصائح وإرشادات طبية موثوقة قبل وبعد العمليات الجراحية', 'Essential Pre-Op & Post-Surgical Medical Advice') ?></h2>
      </div>
      <a href="advice.php" class="btn btn-primary"><?= t('تصفح جميع النصائح الطبية', 'Read All Medical Guides') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($articles as $art):
        $aTitle = $LANG === 'en' ? $art['title_en'] : $art['title_ar'];
        $aCat   = $LANG === 'en' ? $art['category_en'] : $art['category_ar'];
        $aEx    = $LANG === 'en' ? $art['excerpt_en'] : $art['excerpt_ar'];
      ?>
        <article class="clinical-card">
          <div class="card-img-box">
            <img src="<?= htmlspecialchars($art['image_url']) ?>" alt="<?= htmlspecialchars($aTitle) ?>" loading="lazy" />
            <span class="dept-cat-pill"><?= htmlspecialchars($aCat) ?></span>
          </div>
          <div class="card-body">
            <small class="tech-tag"><?= htmlspecialchars($art['author_name']) ?> • <?= (int)$art['read_minutes'] ?> <?= t('دقائق قراءة', 'min read') ?></small>
            <h3><?= htmlspecialchars($aTitle) ?></h3>
            <p><?= htmlspecialchars($aEx) ?></p>
            <a href="advice.php#art-<?= (int)$art['id'] ?>" class="text-link" style="margin-top:auto;">
              <?= t('اقرأ الإرشادات الكاملة', 'Read Complete Clinical Tips') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. CALL TO ACTION BANNER -->
<section class="cta-banner-section">
  <div class="container-ultra">
    <div class="clinical-cta-box">
      <div>
        <span class="kicker" style="color:#5eead4;"><?= t('استشارة فورية ومباشرة', 'PRIORITY SCHEDULING') ?></span>
        <h2 style="color:#fff;"><?= t('هل لديك استفسار حول إجراء جراحي أو فحص طبي؟', 'Need a Second Surgical Opinion or Diagnostic Checkup?') ?></h2>
        <p style="color:rgba(255,255,255,0.85); margin:0;"><?= t('فريقنا الطبي جاهز لمراجعة تقاريرك وتحديد الموعد الأنسب لك مع الاستشاري المختص.', 'Our clinical coordinators are ready to review your medical reports and schedule your visit.') ?></p>
      </div>
      <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
        <a href="appointment.php" class="btn btn-light btn-lg"><?= t('احجز موعدك الآن', 'Schedule Appointment') ?></a>
        <a href="login.php?demo=1" class="btn btn-glass btn-lg"><?= t('تجربة بوابة المريض Demo', 'Patient Demo Portal') ?></a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
