<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'MediCare Surgical & Medical Center') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <!-- Clinical Top Strip -->
  <div class="clinical-top-strip">
    <div class="container-ultra top-strip-flex">
      <span><?= t('طوارئ الجراحة والعناية المركزة 24/7 • معتمد دولياً من هيئة الاعتماد الصحي JCI', '24/7 Surgical Emergency & Critical Care • JCI Internationally Accredited') ?></span>
      <span dir="ltr" style="font-weight:700; color:#5eead4;">Emergency: 9200-08844</span>
    </div>
  </div>

  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <span class="medical-cross-mark">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
        </span>
        <span class="brand-name">
          <strong>MediCare</strong>
          <small><?= t('المركز الطبي والجراحي المتخصص', 'Surgical & Medical Institute') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Home') ?></a>
        <a href="departments.php" class="<?= $currentPage === 'departments.php' ? 'active' : '' ?>"><?= t('الأقسام الطبية والجراحية', 'Departments') ?></a>
        <a href="doctors.php" class="<?= $currentPage === 'doctors.php' ? 'active' : '' ?>"><?= t('الأطباء والاستشاريون', 'Surgeons & Doctors') ?></a>
        <a href="advice.php" class="<?= $currentPage === 'advice.php' ? 'active' : '' ?>"><?= t('النصائح والإرشادات الطبية', 'Medical Advice') ?></a>
        <a href="my-appointments.php" class="<?= $currentPage === 'my-appointments.php' ? 'active' : '' ?>"><?= t('مواعيدي', 'My Appointments') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-pill">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="my-appointments.php" class="patient-chip">
            <span class="teal-dot"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 16)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-xs"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-teal-soft btn-sm"><?= t('بوابة المريض Demo', 'Patient Demo') ?></a>
        <?php endif; ?>

        <a href="appointment.php" class="btn btn-primary btn-sm"><?= t('احجز موعداً', 'Book Appointment') ?></a>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
