<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->execute(['architect@atelier3d.io']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        header('Location: studio.php');
        exit;
    }
}

$pageTitle = t('تسجيل الدخول | Atelier 3D', 'Sign In | Atelier 3D');
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-block" style="display:grid; place-items:center;">
  <div class="arch-card" style="width:100%; max-width:440px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <h2><?= t('بوابة المهندسين والمصممين', 'Atelier 3D Architect Portal') ?></h2>
      <p><?= t('ادخل بضغطة زر عبر حساب مهندس ديكور تجريبي جاهز', 'Launch immediately with our pre-loaded Architect Pro Demo account') ?></p>
      <a href="login.php?demo=1" class="btn btn-accent-soft btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب Demo', 'One-Click Demo Architect Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or sign in with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Email') ?></label>
        <input type="email" name="email" dir="ltr" value="architect@atelier3d.io" required />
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
