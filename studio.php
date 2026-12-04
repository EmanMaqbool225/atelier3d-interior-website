<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('استوديو الغرفة ثلاثي الأبعاد | Atelier 3D', '3D Interior Digital Twin Studio | Atelier 3D');

$designId = isset($_GET['design_id']) ? (int)$_GET['design_id'] : 0;
$addPreset = $_GET['add'] ?? '';

if ($designId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM room_designs WHERE id = ?");
    $stmt->execute([$designId]);
    $design = $stmt->fetch();
} else {
    $design = $pdo->query("SELECT * FROM room_designs ORDER BY id ASC LIMIT 1")->fetch();
}

$roomTitle   = $design['room_title'] ?? 'صالة المعيشة الرئيسية — Living Room 3D';
$wallColor   = $design['wall_color'] ?? '#f2efe9';
$floorColor  = $design['floor_color'] ?? '#8c6d4f';
$lightMode   = $design['lighting_mode'] ?? 'daylight';
$sceneJson   = $design['scene_json'] ?? '[]';

$catalog = $pdo->query("SELECT * FROM furniture_catalog ORDER BY id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<main class="studio-page-wrap">
  <div class="container-xl">
    <!-- Top Studio Bar -->
    <div class="studio-top-bar">
      <div style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap; flex:1;">
        <input type="text" id="studioRoomTitle" value="<?= htmlspecialchars($roomTitle) ?>" style="max-width:340px; font-weight:700;" />
        <span class="budget-pill">
          <?= t('إجمالي التأثيث:', 'Total Budget:') ?>
          <strong id="studioTotalBudget">0</strong> <?= t('ر.س', 'SAR') ?>
        </span>
      </div>
      <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <button type="button" id="resetCameraBtn" class="btn btn-outline btn-sm"><?= t('إعادة ضبط الكاميرا', 'Reset View') ?></button>
        <button type="button" id="saveRoomDesignBtn" class="btn btn-primary btn-sm"><?= t('حفظ المخطط 3D', 'Save 3D Plan') ?></button>
      </div>
    </div>

    <!-- Split 3D Viewport & Controls -->
    <div class="studio-3d-grid">
      <!-- Left/Right Control Sidebar -->
      <aside class="studio-sidebar">
        <!-- 1. Add 3D Furniture -->
        <div class="control-section">
          <h4>1. <?= t('إضافة قطع أثاث ثلاثية الأبعاد', 'Add 3D Furniture Pieces') ?></h4>
          <div class="catalog-mini-grid">
            <?php foreach ($catalog as $catItem):
              $cName = $LANG === 'en' ? $catItem['name_en'] : $catItem['name_ar'];
            ?>
              <button type="button"
                      class="add-mesh-btn"
                      data-type="<?= htmlspecialchars($catItem['mesh_type']) ?>"
                      data-name="<?= htmlspecialchars($catItem['name_en']) ?>"
                      data-color="<?= htmlspecialchars($catItem['default_color']) ?>"
                      data-price="<?= (float)$catItem['price'] ?>">
                <span>+ <?= htmlspecialchars(mb_substr($cName, 0, 22)) ?></span>
                <small><?= number_format((float)$catItem['price'], 0) ?> SAR</small>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 2. Selected Item Transform & Color -->
        <div class="control-section" id="selectedObjectPanel">
          <h4>2. <?= t('تخصيص القطعة المحددة في المشهد', 'Selected Object Controls') ?></h4>
          <p id="selectedObjectLabel" style="font-size:0.84rem; color:var(--accent-terracotta); font-weight:700; margin-bottom:0.75rem;">
            <?= t('انقر على أي قطعة داخل الغرفة 3D لتحديدها', 'Click any 3D piece in the room to select') ?>
          </p>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('لون القطعة', 'Fabric / Finish') ?></label>
              <input type="color" id="objColorPicker" value="#3b5249" style="height:40px; padding:3px;" />
            </div>
            <div class="form-group">
              <label><?= t('التدوير (Rotation)', 'Rotate Angle') ?></label>
              <input type="range" id="objRotateSlider" min="-3.14" max="3.14" step="0.15" value="0" />
            </div>
          </div>

          <div class="move-pad-row">
            <button type="button" class="btn btn-outline btn-xs" data-move="z-"><?= t('للخلف', 'Back') ?></button>
            <button type="button" class="btn btn-outline btn-xs" data-move="z+"><?= t('للأمام', 'Forward') ?></button>
            <button type="button" class="btn btn-outline btn-xs" data-move="x-"><?= t('يسار', 'Left') ?></button>
            <button type="button" class="btn btn-outline btn-xs" data-move="x+"><?= t('يمين', 'Right') ?></button>
            <button type="button" class="btn btn-accent-soft btn-xs" id="deleteSelectedObjBtn"><?= t('حذف', 'Remove') ?></button>
          </div>
        </div>

        <!-- 3. Room Finishes & Lighting Mode -->
        <div class="control-section">
          <h4>3. <?= t('خامات الغرفة والإضاءة المعمارية', 'Room Finishes & Lighting') ?></h4>
          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('طلاء الجدران', 'Wall Paint') ?></label>
              <input type="color" id="roomWallColor" value="<?= htmlspecialchars($wallColor) ?>" style="height:40px; padding:3px;" />
            </div>
            <div class="form-group">
              <label><?= t('أرضية الباركيه', 'Hardwood Floor') ?></label>
              <input type="color" id="roomFloorColor" value="<?= htmlspecialchars($floorColor) ?>" style="height:40px; padding:3px;" />
            </div>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label><?= t('نمط الإضاءة (Atmosphere)', 'Lighting Preset') ?></label>
            <select id="roomLightingSelect">
              <option value="daylight" <?= $lightMode === 'daylight' ? 'selected' : '' ?>><?= t('إضاءة نهارية طبيعية (Daylight)', 'Natural Daylight') ?></option>
              <option value="evening" <?= $lightMode === 'evening' ? 'selected' : '' ?>><?= t('إضاءة مسائية دافئة (Warm Evening)', 'Warm Evening Ambiance') ?></option>
              <option value="studio" <?= $lightMode === 'studio' ? 'selected' : '' ?>><?= t('إضاءة استوديو ساطعة (Studio)', 'Bright Architectural Studio') ?></option>
            </select>
          </div>
        </div>
      </aside>

      <!-- Real-Time Three.js WebGL 3D Canvas -->
      <div class="webgl-stage-container">
        <div id="threeCanvasMount"
             data-initial-scene="<?= htmlspecialchars($sceneJson) ?>"
             data-add-preset="<?= htmlspecialchars($addPreset) ?>"></div>
        <div class="canvas-hud-hint">
          <?= t('اسحب بالماوس للتدوير 360° • عجلة الماوس للتقريب • انقر على أي قطعة لتعديلها', 'Drag to Orbit 360° • Scroll to Zoom • Click any piece to customize') ?>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Load Three.js & OrbitControls from reliable CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="assets/js/studio3d.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
