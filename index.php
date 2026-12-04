


رمز PHP
index
<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('Atelier 3D | منصة التوأم الرقمي للمنازل الذكية والأثاث', 'Atelier 3D | Smart Interior & 3D Furniture Planner');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4800');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$catalogPreview = $pdo->query("SELECT * FROM furniture_catalog ORDER BY id ASC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<style>
  /* Clean borderless typography directly over hero image without boxes or badges */
  .arch-hero {
    position: relative;
    overflow: hidden;
  }
  .hero-viewport {
    position: relative;
    width: 100%;
    height: 76vh;
    min-height: 540px;
    max-height: 760px;
    overflow: hidden;
    background: #18181b;
  }
  .carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: scale(1.02);
    transition: opacity 0.85s ease, transform 1.4s ease, visibility 0.85s ease;
    z-index: 1;
  }
  .carousel-slide.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto;
    transform: scale(1);
    z-index: 3;
  }
  .slide-bg-image {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .arch-scrim {
    position: absolute;
    inset: 0;
    z-index: 2;
    background: linear-gradient(95deg, rgba(24, 24, 27, 0.22) 0%, rgba(24, 24, 27, 0.72) 55%, rgba(24, 24, 27, 0.85) 100%);
  }
  html[dir="ltr"] .arch-scrim {
    background: linear-gradient(265deg, rgba(24, 24, 27, 0.22) 0%, rgba(24, 24, 27, 0.72) 55%, rgba(24, 24, 27, 0.85) 100%);
  }
  .hero-content-container {
    position: relative;
    z-index: 10;
    height: 100%;
    display: flex;
    align-items: center;
  }
  .hero-text-box {
    max-width: 720px;
    color: #ffffff;
  }
  .hero-text-box h1 {
    color: #ffffff !important;
    font-size: clamp(2rem, 4vw, 3.5rem);
    margin-bottom: 1.1rem;
    line-height: 1.22;
    text-shadow: 0 4px 24px rgba(0, 0, 0, 0.65);
  }
  .hero-text-box p {
    color: rgba(255, 255, 255, 0.95) !important;
    font-size: clamp(1rem, 1.5vw, 1.15rem);
    max-width: 56ch;
    margin-bottom: 2rem;
    line-height: 1.65;
    text-shadow: 0 2px 14px rgba(0, 0, 0, 0.6);
  }
  .hero-line-indicators {
    position: absolute;
    bottom: 1.85rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
    display: flex;
    gap: 0.55rem;
  }
  .line-indicator {
    width: 26px;
    height: 3px;
    border: none;
    border-radius: 2px;
    background: rgba(255, 255, 255, 0.35);
    cursor: pointer;
    transition: all 0.3s;
  }
  .line-indicator.active {
    width: 48px;
    background: #f59e0b;
  }
  @media (max-width: 768px) {
    .hero-viewport { height: 480px; min-height: 440px; }
  }
</style>

<!-- Pure Auto-Rotating Architectural Hero (Zero Arrows — Minimal Line Indicators) -->
<section class="arch-hero" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-viewport" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-image" />
        <div class="arch-scrim"></div>
        <div class="container-xl hero-content-container">
          <div class="hero-text-box">
            <h1><?= htmlspecialchars($sTitle) ?></h1>
            <p><?= htmlspecialchars($sSub) ?></p>
            <div class="hero-cta-group">
              <a href="<?= htmlspecialchars($slide['button_link'] ?: 'studio.php') ?>" class="btn btn-primary btn-lg">
                <?= htmlspecialchars($sBtn) ?>
              </a>
              <a href="login.php?demo=1" class="btn btn-glass btn-lg">
                <?= t('جرّب بحساب مهندس Demo', 'Launch Demo Architect') ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Clean Minimalist Line Dots Only (Zero Arrows) -->
    <div class="hero-line-indicators" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="line-indicator <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Interactive 3D Capabilities Highlight -->
<section class="section-block">
  <div class="container-xl">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('أدوات الهندسة الداخلية', 'SPATIAL DESIGN SUITE') ?></span>
        <h2><?= t('تحكم كامل في كل زاوية وإضاءة داخل غرفتك', 'Precision control over layout, materials, and lighting') ?></h2>
      </div>
      <a href="studio.php" class="btn btn-primary"><?= t('ابدأ التصميم ثلاثي الأبعاد', 'Open 3D Studio') ?></a>
    </div>

    <div class="grid-3">
      <div class="arch-card">
        <span class="num-tag">01</span>
        <h3><?= t('معاينة مجسمات 3D بزاوية 360 درجة', '360° Interactive WebGL Viewport') ?></h3>
        <p><?= t('أدر الغرفة بالماوس أو اللمس، قرّب الكاميرا لتفحص تفاصيل الخامات، وحرّك قطع الأثاث بحرية تامة.', 'Orbit, zoom, and pan smoothly around your 3D room while positioning modular furniture pieces in real time.') ?></p>
      </div>
      <div class="arch-card">
        <span class="num-tag">02</span>
        <h3><?= t('محاكاة الإضاءة النهارية والليلية', 'Daylight & Evening Mood Simulation') ?></h3>
        <p><?= t('اختبر تفاعل ألوان الجدران والأرضيات مع ضوء الشمس الطبيعي أو الإضاءة الدافئة المسائية.', 'Switch between crisp natural daylight, warm evening ambiance, and studio inspection lighting with one click.') ?></p>
      </div>
      <div class="arch-card">
        <span class="num-tag">03</span>
        <h3><?= t('حساب الميزانية التلقائي والحفظ السحابي', 'Instant Budget & Cloud Floor Plans') ?></h3>
        <p><?= t('تُحسب التكلفة الإجمالية لقطع الأثاث المختارة لحظياً مع إمكانية حفظ المخطط في قاعدة البيانات.', 'Every added piece updates your furnishing budget automatically, with full MySQL persistence for your floor plans.') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- Featured 3D Furniture Pieces -->
<section class="section-block bg-warm">
  <div class="container-xl">
    <div class="section-head-row">
      <div>
        <span class="kicker"><?= t('مكتبة النماذج ثلاثية الأبعاد', 'MODULAR 3D FURNITURE') ?></span>
        <h2><?= t('قطع أثاث قابلة للتخصيص في الفضاء ثلاثي الأبعاد', 'Curated Pieces Ready for Your 3D Room') ?></h2>
      </div>
      <a href="catalog.php" class="btn btn-outline"><?= t('تصفح الكتالوج الكامل', 'View Full Catalog') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($catalogPreview as $item):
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
                <?= t('معاينة في 3D', 'Place in 3D') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
جارٍ تحليل البيانات
