<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_atelier3d_interior_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            studio_tier VARCHAR(60) DEFAULT 'Architect Pro',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            subtitle_ar TEXT,
            subtitle_en TEXT,
            btn_ar VARCHAR(100) DEFAULT 'افتح استوديو 3D',
            btn_en VARCHAR(100) DEFAULT 'Launch 3D Studio',
            button_link VARCHAR(255) DEFAULT 'studio.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS furniture_catalog (
            id INT AUTO_INCREMENT PRIMARY KEY,
            sku VARCHAR(40) NOT NULL UNIQUE,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            category VARCHAR(100) NOT NULL,
            mesh_type VARCHAR(50) NOT NULL,
            default_color VARCHAR(20) NOT NULL,
            dimensions VARCHAR(80) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS room_designs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            design_code VARCHAR(30) NOT NULL UNIQUE,
            room_title VARCHAR(200) NOT NULL,
            wall_color VARCHAR(20) DEFAULT '#f1ede4',
            floor_color VARCHAR(20) DEFAULT '#8b6b4a',
            lighting_mode ENUM('daylight', 'evening', 'studio') DEFAULT 'daylight',
            scene_json LONGTEXT NOT NULL,
            total_budget DECIMAL(12,2) DEFAULT 0.00,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Atelier 3D Lead Architect']);
    }

    // Demo Architect Account (architect@atelier3d.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['architect@atelier3d.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, studio_tier) VALUES (?, ?, ?, 'Architect Pro')")
            ->execute(['ليلى القحطاني — Layla Al-Qahtani', 'architect@atelier3d.io', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 4 Architectural Hero Slides (Zero arrows, clean indicators)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, btn_ar, btn_en, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                'صمّم منزلك وعاين قطع الأثاث في فضاء ثلاثي الأبعاد حقيقي',
                'Design Your Living Space in Real-Time Interactive 3D',
                'أضف الأرائك، الطاولات، ووحدات الإضاءة، غيّر ألوان الجدران والأرضيات، واختبر الإضاءة النهارية والليلية قبل الشراء.',
                'Place modular furniture, customize wall and hardwood finishes, and simulate day-to-night lighting in WebGL 3D.',
                'افتح استوديو 3D الآن',
                'Launch 3D Room Studio',
                'studio.php',
                'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1700&q=85',
                1
            ],
            [
                'التوأم الرقمي الذكي للمنازل العصرية والمكاتب التنفيذية',
                'Digital Twin Architecture for Modern Residences & Studios',
                'احسب الأبعاد والتكلفة الإجمالية للتأثيث تلقائياً واحفظ مخططاتك الهندسية في السحابة للرجوع إليها في أي وقت.',
                'Real-time spatial dimensions, automated furnishing cost estimation, and cloud-saved architectural floor plans.',
                'استكشف كتالوج الأثاث',
                'Explore 3D Catalog',
                'catalog.php',
                'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1700&q=85',
                2
            ],
            [
                'مكتبة خامات وألوان مستوحاة من التصميم الاسكندنافي والباريسي',
                'Curated Scandinavian & Parisian Material Palettes',
                'تنسيق دقيق للظلال الواقعية والانعكاسات المعمارية يمنحك تصوراً مطابقاً للواقع بنسبة 100%.',
                'Physically-based lighting, soft shadows, and curated interior color palettes crafted for discerning homeowners.',
                'جرّب بحساب Demo',
                'Try Demo Architect',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1700&q=85',
                3
            ]
        ];
        foreach ($slidesSeed as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed 3D Furniture Catalog Items
    if ((int)$pdo->query("SELECT COUNT(*) FROM furniture_catalog")->fetchColumn() === 0) {
        $insF = $pdo->prepare("INSERT INTO furniture_catalog (sku, name_ar, name_en, category, mesh_type, default_color, dimensions, price, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $items = [
            ['AT-SOFA-01', 'أريكة أوسلو المخملية الثلاثية', 'Oslo Modular 3-Seater Sofa', 'Seating', 'sofa', '#3b5249', '220 × 95 × 82 cm', 4200.00, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=900&q=85'],
            ['AT-CHAIR-02', 'كرسي استرخاء ميلانو الجلد', 'Milano Lounge Accent Chair', 'Seating', 'chair', '#b86b43', '82 × 78 × 85 cm', 1850.00, 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=900&q=85'],
            ['AT-TBL-03', 'طاولة قهوة رخامية دائرية', 'Carrara Marble Coffee Table', 'Tables', 'table', '#e5e0d8', '110 × 110 × 42 cm', 1450.00, 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?auto=format&fit=crop&w=900&q=85'],
            ['AT-LAMP-04', 'مصباح أرضي نحاسي مقوّس', 'Arc Brass Standing Floor Lamp', 'Lighting', 'lamp', '#d4af37', '45 × 45 × 175 cm', 920.00, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=85'],
            ['AT-CONS-05', 'وحدة تلفاز وكونسول خشب الجوز', 'Nordic Walnut Media Console', 'Storage', 'console', '#5c4033', '180 × 45 × 55 cm', 2300.00, 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=900&q=85'],
            ['AT-RUG-06', 'سجادة صوف هندسية منسوجة', 'Handwoven Berber Wool Area Rug', 'Decor', 'rug', '#d6cfc2', '300 × 200 × 2 cm', 1100.00, 'https://images.unsplash.com/photo-1600166898405-da9535204843?auto=format&fit=crop&w=900&q=85'],
        ];
        foreach ($items as $it) {
            $insF->execute($it);
        }
    }

    // Seed Pre-built 3D Room Design for Demo Account
    if ((int)$pdo->query("SELECT COUNT(*) FROM room_designs")->fetchColumn() === 0) {
        $defaultScene = json_encode([
            ['type' => 'rug', 'name' => 'Handwoven Berber Wool Area Rug', 'color' => '#d6cfc2', 'price' => 1100, 'x' => 0, 'z' => 0.2, 'rotY' => 0],
            ['type' => 'sofa', 'name' => 'Oslo Modular 3-Seater Sofa', 'color' => '#3b5249', 'price' => 4200, 'x' => 0, 'z' => -1.4, 'rotY' => 0],
            ['type' => 'table', 'name' => 'Carrara Marble Coffee Table', 'color' => '#e5e0d8', 'price' => 1450, 'x' => 0, 'z' => 0.25, 'rotY' => 0],
            ['type' => 'chair', 'name' => 'Milano Lounge Accent Chair', 'color' => '#b86b43', 'price' => 1850, 'x' => 1.85, 'z' => 0.2, 'rotY' => -0.75],
            ['type' => 'lamp', 'name' => 'Arc Brass Standing Floor Lamp', 'color' => '#d4af37', 'price' => 920, 'x' => -1.85, 'z' => -1.35, 'rotY' => 0.4]
        ], JSON_UNESCAPED_UNICODE);

        $pdo->prepare("INSERT INTO room_designs (user_id, design_code, room_title, wall_color, floor_color, lighting_mode, scene_json, total_budget) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$demoUserId, 'ROOM-301', 'صالة المعيشة الرئيسية — Penthouse Living Room', '#f2efe9', '#8c6d4f', 'daylight', $defaultScene, 9520.00]);
    }

    $defaults = [
        'site_name' => 'Atelier 3D — Smart Interior & Digital Twin Studio',
        'slider_interval_ms' => '4800'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
