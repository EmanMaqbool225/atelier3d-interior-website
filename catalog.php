<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('كتالوج الأثاث ثلاثي الأبعاد | Atelier 3D', '3D Furniture Catalog | Atelier 3D');
$items = $pdo->query("SELECT * FROM furniture_catalog ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block">
  <div class="container-xl">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('مكتبة النماذج الهندسية', '3D ASSET LIBRARY') ?></span>
        <h1><?= t('كتالوج قطع الأثاث والإنارة', 'Modular Furniture & Lighting Catalog') ?></h1>
      </div>
      <a href="studio.php" class="btn btn-primary"><?= t('افتح استوديو 3D', 'Open 3D Studio') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($items as $item):
        $name = $LANG === 'en' ? $item['name_en'] : $item['name_ar'];
      ?>
        <article class="furniture-card">
          <div class="furn-img">
            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($name) ?>" />
            <span class="sku-badge" dir="ltr"><?= htmlspecialchars($item['sku']) ?></span>
          </div>
          <div class="furn-body">
            <small class="cat-text"><?= htmlspecialchars($item['category']) ?> • <span dir="ltr"><?= htmlspecialchars($item['dimensions']) ?></span></small>
            <h3><?= htmlspecialchars($name) ?></h3>
            <div class="furn-footer">
              <strong><?= number_format((float)$item['price'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
              <a href="studio.php?add=<?= urlencode($item['mesh_type']) ?>" class="btn btn-primary btn-sm">
                <?= t('أضف إلى الغرفة 3D', 'Place in 3D Room') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
