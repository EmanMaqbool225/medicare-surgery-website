<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('مواعيدي الطبية | MediCare', 'My Appointments | MediCare');
$appointments = $pdo->query("SELECT * FROM appointments ORDER BY id DESC LIMIT 20")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الملف الطبي للمواعيد', 'PATIENT APPOINTMENT LEDGER') ?></span>
        <h1><?= t('مواعيدي الطبية والاستشارات الجراحية', 'Scheduled Medical & Surgical Visits') ?> (<?= count($appointments) ?>)</h1>
      </div>
      <a href="appointment.php" class="btn btn-primary">+ <?= t('حجز موعد جديد', 'Book New Visit') ?></a>
    </div>

    <div class="clinical-panel">
      <div class="table-responsive">
        <table class="med-table">
          <thead>
            <tr>
              <th><?= t('رقم المرجع', 'Ref #') ?></th>
              <th><?= t('اسم المريض', 'Patient') ?></th>
              <th><?= t('القسم', 'Department') ?></th>
              <th><?= t('الطبيب الاستشاري', 'Consultant') ?></th>
              <th><?= t('التاريخ والوقت', 'Date & Time') ?></th>
              <th><?= t('نوع الزيارة', 'Visit Type') ?></th>
              <th><?= t('الحالة', 'Status') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($appointments as $ap): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($ap['booking_ref']) ?></strong></td>
                <td><?= htmlspecialchars($ap['patient_name']) ?></td>
                <td><?= htmlspecialchars($ap['department_name']) ?></td>
                <td><strong><?= htmlspecialchars($ap['doctor_name']) ?></strong></td>
                <td><?= htmlspecialchars($ap['preferred_date']) ?> (<?= htmlspecialchars($ap['preferred_time']) ?>)</td>
                <td><?= htmlspecialchars($ap['visit_type']) ?></td>
                <td><span class="status-badge"><?= strtoupper(htmlspecialchars($ap['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
