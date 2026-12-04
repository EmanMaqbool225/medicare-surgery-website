<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name, phone FROM users WHERE email = ?");
    $stmt->execute(['patient@medicare-clinic.org']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        $_SESSION['user_phone'] = $u['phone'];
        header('Location: my-appointments.php');
        exit;
    }
}

$pageTitle = t('بوابة المرضى | MediCare', 'Patient Portal | MediCare');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded" style="display:grid; place-items:center;">
  <div class="clinical-panel" style="width:100%; max-width:440px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <h2><?= t('بوابة المرضى الرقمية', 'MediCare Patient Portal') ?></h2>
      <p><?= t('ادخل بضغطة زر عبر حساب مريض تجريبي جاهز لمتابعة المواعيد', 'Launch immediately with our pre-configured Patient Demo account') ?></p>
      <a href="login.php?demo=1" class="btn btn-teal-soft btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب مريض Demo', 'One-Click Patient Demo Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or continue with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Email') ?></label>
        <input type="email" name="email" dir="ltr" value="patient@medicare-clinic.org" required />
      </div>
      <div class="form-group">
        <label><?= t('كلمة المرور', 'Password') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><?= t('تسجيل الدخول', 'Sign In') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
