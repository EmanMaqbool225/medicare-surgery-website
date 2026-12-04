<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('حجز موعد طبي أو استشارة جراحية | MediCare', 'Book Medical & Surgical Appointment | MediCare');

$departments = $pdo->query("SELECT * FROM departments ORDER BY id ASC")->fetchAll();
$doctors     = $pdo->query("SELECT * FROM doctors ORDER BY id ASC")->fetchAll();

$preDept   = $_GET['dept'] ?? '';
$preDoctor = $_GET['doctor'] ?? '';
$patName   = $_SESSION['user_name'] ?? '';
$patPhone  = $_SESSION['user_phone'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('نظام المواعيد الذكي', 'ONLINE SCHEDULING') ?></span>
        <h1><?= t('حجز موعد استشارة جراحية أو فحص تشخيصي', 'Schedule a Surgical Consultation or Checkup') ?></h1>
      </div>
    </div>

    <div class="appointment-split-grid">
      <div class="clinical-panel">
        <form id="bookAppointmentForm">
          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('اسم المريض الكامل', 'Patient Full Name') ?> *</label>
              <input type="text" id="aptName" value="<?= htmlspecialchars($patName) ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('رقم الجوال للتأكيد', 'Mobile Number') ?> *</label>
              <input type="text" id="aptPhone" value="<?= htmlspecialchars($patPhone) ?>" dir="ltr" required placeholder="05XXXXXXXX" />
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('القسم الطبي أو الجراحي', 'Medical / Surgical Department') ?></label>
              <select id="aptDept">
                <?php foreach ($departments as $d):
                  $dn = $LANG === 'en' ? $d['name_en'] : $d['name_ar'];
                ?>
                  <option value="<?= htmlspecialchars($dn) ?>" <?= $preDept === $dn ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dn) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label><?= t('الطبيب الاستشاري', 'Consulting Surgeon / Physician') ?></label>
              <select id="aptDoctor">
                <?php foreach ($doctors as $doc):
                  $docN = $LANG === 'en' ? $doc['name_en'] : $doc['name_ar'];
                ?>
                  <option value="<?= htmlspecialchars($docN) ?>" <?= $preDoctor === $docN ? 'selected' : '' ?>>
                    <?= htmlspecialchars($docN) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('التاريخ المفضل', 'Preferred Date') ?> *</label>
              <input type="date" id="aptDate" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('الفترة الزمنية', 'Preferred Time Slot') ?></label>
              <select id="aptTime">
                <option value="09:30 AM">09:30 AM</option>
                <option value="11:00 AM" selected>11:00 AM</option>
                <option value="04:30 PM">04:30 PM</option>
                <option value="07:00 PM">07:00 PM</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label><?= t('نوع الزيارة', 'Visit Type') ?></label>
            <select id="aptVisitType">
              <option value="استشارة جراحية — Surgical Consultation"><?= t('استشارة جراحية وتقييم عملية', 'Surgical Consultation & Pre-Op Evaluation') ?></option>
              <option value="متابعة ما بعد العملية — Post-Op Follow-Up"><?= t('متابعة ما بعد العملية الجراحية', 'Post-Operative Recovery Follow-Up') ?></option>
              <option value="فحص تشخيصي شامل — Comprehensive Checkup"><?= t('فحص تشخيصي وأشعة', 'Diagnostic Imaging & Checkup') ?></option>
            </select>
          </div>

          <div class="form-group">
            <label><?= t('الأعراض أو ملاحظات طبية (اختياري)', 'Symptoms or Clinical Notes (Optional)') ?></label>
            <textarea id="aptNotes" rows="3" placeholder="<?= t('اذكر باختصار سبب الزيارة أو أي تقارير طبية سابقة...', 'Briefly describe your symptoms or prior medical history...') ?>"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg">
            <?= t('تأكيد حجز الموعد الطبي', 'Confirm Medical Appointment') ?>
          </button>
        </form>
      </div>

      <div style="display:flex; flex-direction:column; gap:1.25rem;">
        <div class="clinical-panel" style="background:var(--bg-navy); color:#fff;">
          <h3 style="color:#fff;"><?= t('إرشادات هامة قبل الحضور للموعد', 'Important Patient Guidelines') ?></h3>
          <p style="color:rgba(255,255,255,0.82);"><?= t('يرجى الحضور قبل موعد الاستشارة بـ 15 دقيقة لإتمام التسجيل وقياس العلامات الحيوية الأولية.', 'Please arrive 15 minutes prior to your scheduled consultation for vital signs triage.') ?></p>
          <p style="color:rgba(255,255,255,0.82); margin:0;"><?= t('يُرجى إحضار قائمة الأدوية الحالية وصور الأشعة أو التحاليل المخبرية السابقة.', 'Bring your current medication list and any previous lab or radiology reports.') ?></p>
        </div>

        <div id="aptSuccessCard" class="clinical-panel success-panel" hidden>
          <span class="dept-cat-pill static"><?= t('تم تأكيد الموعد بنجاح ✓', 'Appointment Confirmed ✓') ?></span>
          <h3 style="margin-top:0.75rem;"><?= t('رقم المرجع الطبي:', 'Reference ID:') ?> <span id="aptRefCode" dir="ltr"></span></h3>
          <a href="my-appointments.php" class="btn btn-primary btn-block" style="margin-top:0.85rem;">
            <?= t('استعراض في صفحة مواعيدي', 'View in My Appointments') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
