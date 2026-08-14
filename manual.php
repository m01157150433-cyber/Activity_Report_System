<?php
$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

$text = [
    'ms' => [
        'title' => 'Manual Pengguna',
        'subtitle' => 'Panduan lengkap Sistem Laporan Aktiviti Sekolah',
        'brand' => 'Manual Pengguna',
        'brand_sub' => 'Panduan Sistem',
        'home' => 'Laman Utama',
        'toc' => 'Isi Kandungan',
        'intro_title' => '1. Pengenalan',
        'intro_body' => 'Sistem ini membolehkan guru atau penyelaras menghantar laporan aktiviti/pertandingan sekolah, dan admin menyemak, mengedit, atau memadam rekod melalui panel pentadbiran.',
        'lang_title' => '2. Menukar Bahasa',
        'lang_body' => 'Gunakan butang BM / CH / EN di penjuru atas setiap halaman untuk menukar antara Bahasa Melayu, Cina, dan Inggeris.',
        'submit_title' => '3. Menghantar Laporan (Pengguna)',
        'submit_steps' => [
            'Buka Laman Utama, kemudian klik Hantar Laporan.',
            'Isi maklumat asas: tarikh aktiviti, tahun, dan kategori.',
            'Lengkapkan objektif, kandungan aktiviti, dan tindakan susulan (jika ada).',
            'Masukkan peserta dan senarai nama pelajar.',
            'Muat naik evidens (pilihan) dan sekurang-kurangnya 3 gambar aktiviti.',
            'Klik Hantar Laporan. Anda akan dibawa ke halaman kejayaan.',
        ],
        'admin_title' => '4. Log Masuk Admin',
        'admin_body' => 'Dari Laman Utama, klik Log Masuk Admin. Medan nama pengguna dan katalaluan telah diisi secara lalai untuk kemudahan ujian. Klik Log Masuk untuk masuk ke panel admin.',
        'admin_cred' => 'Lalai ujian: admin / admin123',
        'dash_title' => '5. Panel Admin',
        'dash_steps' => [
            'Lihat kad statistik: jumlah laporan, laporan bulan ini, sukan, dan akademik.',
            'Gunakan Kalender Aktiviti untuk melihat aktiviti mengikut tarikh; klik acara untuk edit.',
            'Dalam jadual, gunakan kotak carian untuk menapis rekod.',
            'Klik Edit untuk kemaskini, atau Padam untuk buang rekod (dengan pengesahan).',
            'Gunakan Eksport Excel untuk muat turun data laporan.',
        ],
        'edit_title' => '6. Mengedit Laporan',
        'edit_body' => 'Dalam borang edit, kemaskini medan yang diperlukan kemudian klik Simpan Perubahan. Klik Batal untuk kembali tanpa menyimpan.',
        'tips_title' => '7. Tip & Nota',
        'tips' => [
            'Medan bertanda * adalah wajib.',
            'Format tarikh: YYYY-MM-DD (contoh: 2025-03-15).',
            'Fail evidens: PDF, JPG, atau PNG.',
            'Gambar aktiviti: format imej; minimum 3 fail.',
            'Sistem ini mesra mudah alih — gunakan pada telefon, tablet, atau komputer.',
        ],
        'support_title' => '8. Sokongan',
        'support_body' => 'Untuk isu teknikal atau penambahbaikan, hubungi pembangun sistem.',
        'back' => 'Kembali ke Laman Utama',
        'start_report' => 'Mula Hantar Laporan',
        'go_login' => 'Ke Log Masuk Admin',
    ],
    'zh' => [
        'title' => '使用手册',
        'subtitle' => '学校活动报告系统完整指南',
        'brand' => '使用手册',
        'brand_sub' => '系统指南',
        'home' => '主页',
        'toc' => '目录',
        'intro_title' => '1. 简介',
        'intro_body' => '本系统供教师或协调员提交学校活动/比赛报告，管理员可通过管理面板审核、编辑或删除记录。',
        'lang_title' => '2. 切换语言',
        'lang_body' => '使用每页右上角的 BM / CH / EN 按钮在马来文、中文和英文之间切换。',
        'submit_title' => '3. 提交报告（用户）',
        'submit_steps' => [
            '打开主页，点击“提交报告”。',
            '填写基本信息：活动日期、年份和类别。',
            '完善活动目标、内容及后续改进（如有）。',
            '填写参与者和学生名单。',
            '上传成绩证明（可选）以及至少 3 张活动照片。',
            '点击“提交报告”，将进入成功页面。',
        ],
        'admin_title' => '4. 管理员登录',
        'admin_body' => '在主页点击“管理员登录”。为方便测试，用户名和密码已预填。点击登录进入管理面板。',
        'admin_cred' => '测试默认：admin / admin123',
        'dash_title' => '5. 管理面板',
        'dash_steps' => [
            '查看统计卡片：报告总数、本月、运动、学术。',
            '使用活动日历按日期查看；点击事件可编辑。',
            '在表格中使用搜索框筛选记录。',
            '点击“编辑”更新，或“删除”移除记录（需确认）。',
            '使用“导出 Excel”下载报告数据。',
        ],
        'edit_title' => '6. 编辑报告',
        'edit_body' => '在编辑表单中修改所需字段，然后点击“保存更改”。点击“取消”可返回且不保存。',
        'tips_title' => '7. 提示与说明',
        'tips' => [
            '标有 * 的字段为必填。',
            '日期格式：YYYY-MM-DD（例如：2025-03-15）。',
            '证明文件：PDF、JPG 或 PNG。',
            '活动照片：图片格式；至少 3 个文件。',
            '系统支持响应式设计，可在手机、平板或电脑上使用。',
        ],
        'support_title' => '8. 支持',
        'support_body' => '如遇技术问题或需要改进，请联系系统开发者。',
        'back' => '返回主页',
        'start_report' => '开始提交报告',
        'go_login' => '前往管理员登录',
    ],
    'en' => [
        'title' => 'User Manual',
        'subtitle' => 'Complete guide to the School Activity Report System',
        'brand' => 'User Manual',
        'brand_sub' => 'System Guide',
        'home' => 'Home',
        'toc' => 'Contents',
        'intro_title' => '1. Introduction',
        'intro_body' => 'This system lets teachers or coordinators submit school activity/competition reports, while admins review, edit, or delete records from the admin panel.',
        'lang_title' => '2. Changing Language',
        'lang_body' => 'Use the BM / CH / EN buttons at the top of each page to switch between Malay, Chinese, and English.',
        'submit_title' => '3. Submitting a Report (Users)',
        'submit_steps' => [
            'Open the Home page, then click Submit Report.',
            'Fill in basic info: activity date, year, and category.',
            'Complete the objective, activity content, and follow-up actions (if any).',
            'Enter participants and the student name list.',
            'Upload evidence (optional) and at least 3 activity photos.',
            'Click Submit Report. You will be taken to a success page.',
        ],
        'admin_title' => '4. Admin Login',
        'admin_body' => 'From Home, click Admin Login. Username and password are pre-filled for easy testing. Click Sign In to open the admin panel.',
        'admin_cred' => 'Test default: admin / admin123',
        'dash_title' => '5. Admin Panel',
        'dash_steps' => [
            'Review stat cards: total reports, this month, sports, and academic.',
            'Use the Activity Calendar to browse by date; click an event to edit.',
            'In the table, use the search box to filter records.',
            'Click Edit to update, or Delete to remove a record (with confirmation).',
            'Use Export Excel to download report data.',
        ],
        'edit_title' => '6. Editing a Report',
        'edit_body' => 'In the edit form, update the needed fields, then click Save Changes. Click Cancel to go back without saving.',
        'tips_title' => '7. Tips & Notes',
        'tips' => [
            'Fields marked * are required.',
            'Date format: YYYY-MM-DD (example: 2025-03-15).',
            'Evidence files: PDF, JPG, or PNG.',
            'Activity photos: image formats; minimum 3 files.',
            'The system is responsive — use it on phone, tablet, or desktop.',
        ],
        'support_title' => '8. Support',
        'support_body' => 'For technical issues or improvements, contact the system developer.',
        'back' => 'Back to Home',
        'start_report' => 'Start Submit Report',
        'go_login' => 'Go to Admin Login',
    ],
];
$t = $text[$lang];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="app-nav">
    <div class="container nav-inner">
        <a class="brand-lockup" href="index.php?lang=<?= urlencode($lang) ?>">
            <div class="brand-mark"><i class="bi bi-book-half"></i></div>
            <div class="brand-text">
                <strong><?= htmlspecialchars($t['brand']) ?></strong>
                <span><?= htmlspecialchars($t['brand_sub']) ?></span>
            </div>
        </a>
        <div class="nav-actions">
            <div class="lang-switch">
                <a href="?lang=ms" class="<?= $lang === 'ms' ? 'active' : '' ?>">BM</a>
                <a href="?lang=zh" class="<?= $lang === 'zh' ? 'active' : '' ?>">CH</a>
                <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
            </div>
            <a href="index.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm">
                <i class="bi bi-house-door me-1"></i><?= htmlspecialchars($t['home']) ?>
            </a>
        </div>
    </div>
</nav>

<div class="container page-shell">
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="panel manual-toc sticky-toc">
                <div class="panel-body">
                    <div class="form-section-title mb-3"><span class="dot"></span><?= htmlspecialchars($t['toc']) ?></div>
                    <nav class="toc-nav">
                        <a href="#intro"><?= htmlspecialchars($t['intro_title']) ?></a>
                        <a href="#lang"><?= htmlspecialchars($t['lang_title']) ?></a>
                        <a href="#submit"><?= htmlspecialchars($t['submit_title']) ?></a>
                        <a href="#admin"><?= htmlspecialchars($t['admin_title']) ?></a>
                        <a href="#dash"><?= htmlspecialchars($t['dash_title']) ?></a>
                        <a href="#edit"><?= htmlspecialchars($t['edit_title']) ?></a>
                        <a href="#tips"><?= htmlspecialchars($t['tips_title']) ?></a>
                        <a href="#support"><?= htmlspecialchars($t['support_title']) ?></a>
                    </nav>
                    <div class="d-grid gap-2 mt-3">
                        <a href="laporan_bilingual.php?lang=<?= urlencode($lang) ?>" class="btn btn-accent btn-sm"><?= htmlspecialchars($t['start_report']) ?></a>
                        <a href="login.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm"><?= htmlspecialchars($t['go_login']) ?></a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="page-hero mb-3">
                <div>
                    <span class="section-kicker"><i class="bi bi-journal-text"></i> <?= htmlspecialchars($t['brand_sub']) ?></span>
                    <h1><?= htmlspecialchars($t['title']) ?></h1>
                    <p class="muted mb-0"><?= htmlspecialchars($t['subtitle']) ?></p>
                </div>
            </div>

            <article class="panel panel-accent mb-3 animate-in" id="intro">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['intro_title']) ?></h2>
                    <p class="mb-0"><?= htmlspecialchars($t['intro_body']) ?></p>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="lang">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['lang_title']) ?></h2>
                    <p class="mb-0"><?= htmlspecialchars($t['lang_body']) ?></p>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="submit">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['submit_title']) ?></h2>
                    <ol class="manual-list">
                        <?php foreach ($t['submit_steps'] as $step): ?>
                            <li><?= htmlspecialchars($step) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="admin">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['admin_title']) ?></h2>
                    <p><?= htmlspecialchars($t['admin_body']) ?></p>
                    <div class="alert-soft success mb-0">
                        <i class="bi bi-key-fill"></i>
                        <span><?= htmlspecialchars($t['admin_cred']) ?></span>
                    </div>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="dash">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['dash_title']) ?></h2>
                    <ol class="manual-list">
                        <?php foreach ($t['dash_steps'] as $step): ?>
                            <li><?= htmlspecialchars($step) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="edit">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['edit_title']) ?></h2>
                    <p class="mb-0"><?= htmlspecialchars($t['edit_body']) ?></p>
                </div>
            </article>

            <article class="panel mb-3 animate-in" id="tips">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['tips_title']) ?></h2>
                    <ul class="manual-list">
                        <?php foreach ($t['tips'] as $tip): ?>
                            <li><?= htmlspecialchars($tip) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </article>

            <article class="panel mb-4 animate-in" id="support">
                <div class="panel-body">
                    <h2 class="manual-h"><?= htmlspecialchars($t['support_title']) ?></h2>
                    <p><?= htmlspecialchars($t['support_body']) ?></p>
                    <p class="mb-3"><strong>khorenming</strong></p>
                    <a href="index.php?lang=<?= urlencode($lang) ?>" class="btn btn-brand">
                        <i class="bi bi-house-door me-2"></i><?= htmlspecialchars($t['back']) ?>
                    </a>
                </div>
            </article>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
