  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong style="font-size:1.45rem; color:#fff;">MediCare Surgical &amp; Medical</strong>
        <p><?= t('صرح طبي وجراحي متكامل يقدم أعلى معايير الجراحة الدقيقة، الرعاية القلبية، والتثقيف الصحي الموثوق بإشراف نخبة من الاستشاريين.', 'Comprehensive surgical and clinical center delivering minimally invasive procedures, advanced diagnostics, and patient-centered recovery.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('الأقسام والخدمات', 'Clinical Services') ?></h4>
          <a href="departments.php"><?= t('الأقسام الجراحية والتشخيصية', 'Surgical & Medical Departments') ?></a>
          <a href="doctors.php"><?= t('دليل الأطباء والاستشاريين', 'Consultants & Surgeons Directory') ?></a>
          <a href="advice.php"><?= t('موسوعة النصائح الطبية', 'Pre & Post-Op Medical Guides') ?></a>
        </div>
        <div>
          <h4><?= t('رعاية المرضى', 'Patient Care') ?></h4>
          <a href="appointment.php"><?= t('حجز موعد استشارة أو فحص', 'Schedule a Consultation') ?></a>
          <a href="my-appointments.php"><?= t('إدارة مواعيدي الطبية', 'Manage My Appointments') ?></a>
          <a href="login.php?demo=1"><?= t('دخول سريع بحساب مريض تجريبي', 'One-Click Patient Demo') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 MediCare Surgical &amp; Medical Institute. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
