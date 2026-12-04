<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('تصاميمي ومخططاتي المحفوظة | Atelier 3D', 'Saved 3D Floor Plans | Atelier 3D');
$designs = $pdo->query("SELECT * FROM room_designs ORDER BY updated_at DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block">
  <div class="container-xl">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('الأرشيف المعماري', 'CLOUD FLOOR PLANS') ?></span>
        <h1><?= t('مخططات الغرف ثلاثية الأبعاد المحفوظة', 'Saved 3D Room Designs') ?> (<?= count($designs) ?>)</h1>
      </div>
      <a href="studio.php" class="btn btn-primary">+ <?= t('تصميم غرفة جديدة', 'New 3D Room') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($designs as $d):
        $objs = json_decode($d['scene_json'], true) ?: [];
      ?>
        <article class="arch-card">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
            <span class="sku-badge" dir="ltr"><?= htmlspecialchars($d['design_code']) ?></span>
            <small style="color:var(--text-muted);"><?= htmlspecialchars(date('Y-m-d', strtotime($d['updated_at']))) ?></small>
          </div>
          <h3><?= htmlspecialchars($d['room_title']) ?></h3>
          <p style="font-size:0.88rem;">
            <?= count($objs) ?> <?= t('قطع أثاث في المشهد', '3D pieces') ?> •
            <strong><?= number_format((float)$d['total_budget'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
          </p>
          <div style="display:flex; gap:0.5rem; margin-top:1rem;">
            <a href="studio.php?design_id=<?= (int)$d['id'] ?>" class="btn btn-primary btn-sm" style="flex:1;">
              <?= t('فتح في استوديو 3D', 'Open in 3D Studio') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
