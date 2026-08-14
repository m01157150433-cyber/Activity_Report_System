<?php
$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

$text = [
    'ms' => [
        'brand' => 'Laporan Aktiviti Sekolah',
        'brand_sub' => 'Sistem Pelaporan',
        'title' => 'Sistem Laporan Aktiviti & Pertandingan',
        'desc' => 'Hantar laporan aktiviti dengan cepat, atau log masuk sebagai admin untuk semak dan urus rekod.',
        'report' => 'Hantar Laporan',
        'login' => 'Log Masuk Admin',
        'manual' => 'Manual Pengguna',
        'footer' => 'Dibangunkan untuk pengurusan aktiviti pelajar',
        'f1_title' => 'Borang dwibahasa',
        'f1_desc' => 'Isi laporan dalam BM, Cina atau Inggeris mengikut keperluan anda.',
        'f2_title' => 'Muat naik bukti',
        'f2_desc' => 'Lampirkan gambar aktiviti dan evidens pencapaian dengan mudah.',
        'f3_title' => 'Pantauan admin',
        'f3_desc' => 'Kalendar, carian dan kemaskini laporan dalam satu tempat.',
        'kicker' => 'Portal Sekolah',
    ],
    'zh' => [
        'brand' => '学校活动报告',
        'brand_sub' => '报告系统',
        'title' => '学校比赛 / 活动报告系统',
        'desc' => '快速提交活动报告，或登录管理员账户审核与管理记录。',
        'report' => '提交报告',
        'login' => '管理员登录',
        'manual' => '使用手册',
        'footer' => '用于学生活动管理的系统',
        'f1_title' => '多语言表单',
        'f1_desc' => '可用马来文、中文或英文填写报告。',
        'f2_title' => '上传证明',
        'f2_desc' => '轻松附上活动照片与成绩证明。',
        'f3_title' => '管理监控',
        'f3_desc' => '日历、搜索与报告更新集于一处。',
        'kicker' => '学校门户',
    ],
    'en' => [
        'brand' => 'School Activity Report',
        'brand_sub' => 'Reporting System',
        'title' => 'School Competition & Activity Report System',
        'desc' => 'Submit activity reports quickly, or sign in as admin to review and manage records.',
        'report' => 'Submit Report',
        'login' => 'Admin Login',
        'manual' => 'User Manual',
        'footer' => 'Built for student activity management',
        'f1_title' => 'Multilingual form',
        'f1_desc' => 'Fill reports in Malay, Chinese, or English as needed.',
        'f2_title' => 'Upload evidence',
        'f2_desc' => 'Attach activity photos and achievement evidence easily.',
        'f3_title' => 'Admin oversight',
        'f3_desc' => 'Calendar, search, and report updates in one place.',
        'kicker' => 'School Portal',
    ],
];
$t = $text[$lang];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<div class="landing-wrap">
    <div class="container landing-top">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="brand-lockup">
                <div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="brand-text">
                    <strong><?= htmlspecialchars($t['brand']) ?></strong>
                    <span><?= htmlspecialchars($t['brand_sub']) ?></span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="manual.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm">
                    <i class="bi bi-book me-1"></i><?= htmlspecialchars($t['manual']) ?>
                </a>
                <div class="lang-switch" aria-label="Language">
                    <a href="?lang=ms" class="<?= $lang === 'ms' ? 'active' : '' ?>">BM</a>
                    <a href="?lang=zh" class="<?= $lang === 'zh' ? 'active' : '' ?>">CH</a>
                    <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
                </div>
            </div>
        </div>
    </div>

    <main class="landing-hero">
        <div class="hero-shell">
            <section class="hero-copy">
                <span class="section-kicker" style="background:rgba(255,255,255,0.14);color:#fff;border-color:rgba(255,255,255,0.2)">
                    <i class="bi bi-building"></i> <?= htmlspecialchars($t['kicker']) ?>
                </span>
                <h1 class="hero-brand"><?= htmlspecialchars($t['brand']) ?></h1>
                <p class="hero-lead"><?= htmlspecialchars($t['desc']) ?></p>
                <div class="hero-actions">
                    <a href="laporan_bilingual.php?lang=<?= urlencode($lang) ?>" class="btn btn-accent btn-lg-soft">
                        <i class="bi bi-pencil-square me-2"></i><?= htmlspecialchars($t['report']) ?>
                    </a>
                    <a href="login.php?lang=<?= urlencode($lang) ?>" class="btn btn-light btn-lg-soft">
                        <i class="bi bi-shield-lock me-2"></i><?= htmlspecialchars($t['login']) ?>
                    </a>
                </div>
            </section>

            <aside class="hero-side">
                <div class="feature-tile">
                    <div class="feature-icon"><i class="bi bi-translate"></i></div>
                    <div>
                        <h3><?= htmlspecialchars($t['f1_title']) ?></h3>
                        <p><?= htmlspecialchars($t['f1_desc']) ?></p>
                    </div>
                </div>
                <div class="feature-tile">
                    <div class="feature-icon"><i class="bi bi-images"></i></div>
                    <div>
                        <h3><?= htmlspecialchars($t['f2_title']) ?></h3>
                        <p><?= htmlspecialchars($t['f2_desc']) ?></p>
                    </div>
                </div>
                <div class="feature-tile">
                    <div class="feature-icon"><i class="bi bi-calendar2-check"></i></div>
                    <div>
                        <h3><?= htmlspecialchars($t['f3_title']) ?></h3>
                        <p><?= htmlspecialchars($t['f3_desc']) ?></p>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</div>
</body>
</html>
