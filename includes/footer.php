  <footer class="site-footer">
    <div class="container-xl footer-inner">
      <div class="footer-brand">
        <strong style="font-size:1.35rem; letter-spacing:0.08em;">ATELIER 3D</strong>
        <p><?= t('منصة التوأم الرقمي لتصميم الديكور الداخلي ومعاينة الأثاث والإضاءة بتقنية WebGL ثلاثية الأبعاد.', 'Architectural 3D interior planning and WebGL furniture visualization studio engineered for homeowners and designers.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('الاستوديو', 'Studio') ?></h4>
          <a href="studio.php"><?= t('مصمم الغرف ثلاثي الأبعاد', 'Interactive 3D Room Planner') ?></a>
          <a href="catalog.php"><?= t('مكتبة قطع الأثاث', 'Modular Furniture Catalog') ?></a>
          <a href="my-designs.php"><?= t('المخططات المحفوظة', 'Saved Floor Plans') ?></a>
        </div>
        <div>
          <h4><?= t('الحساب', 'Account') ?></h4>
          <a href="login.php?demo=1"><?= t('دخول فوري بحساب مهندس تجريبي', 'One-Click Demo Architect') ?></a>
          <a href="login.php"><?= t('تسجيل الدخول', 'Sign In') ?></a>
        </div>
      </div>
    </div>
    <div class="container-xl footer-bottom">
      <p>© 2026 Atelier 3D Architectural Systems. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
