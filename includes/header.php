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
  <title><?= htmlspecialchars($pageTitle ?? 'Atelier 3D — Smart Interior & Digital Twin Studio') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-xl header-inner">
      <a href="index.php" class="brand">
        <span class="brand-cube">3D</span>
        <span class="brand-name">
          <strong>ATELIER 3D</strong>
          <small><?= t('التوأم الرقمي للتصميم الداخلي', 'Smart Interior Digital Twin') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Home') ?></a>
        <a href="studio.php" class="<?= $currentPage === 'studio.php' ? 'active' : '' ?>"><?= t('استوديو الغرفة 3D', '3D Room Studio') ?></a>
        <a href="catalog.php" class="<?= $currentPage === 'catalog.php' ? 'active' : '' ?>"><?= t('كتالوج الأثاث', '3D Catalog') ?></a>
        <a href="my-designs.php" class="<?= $currentPage === 'my-designs.php' ? 'active' : '' ?>"><?= t('تصاميمي المحفوظة', 'Saved Plans') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-switch">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="my-designs.php" class="user-pill">
            <span class="dot-live"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 18)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-sm"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-accent-soft btn-sm"><?= t('دخول تجريبي Demo', 'Demo Architect') ?></a>
          <a href="login.php" class="btn btn-primary btn-sm"><?= t('تسجيل الدخول', 'Sign In') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
