<?php
$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

$texts = [
    'ms' => [
        'brand' => 'Laporan Aktiviti',
        'brand_sub' => 'Borang Penyerahan',
        'title' => 'Borang Laporan Aktiviti Sekolah',
        'subtitle' => 'Sila isi maklumat dengan lengkap dan tepat',
        'date' => 'Tarikh Aktiviti',
        'participants' => 'Peserta',
        'objective' => 'Objektif',
        'content' => 'Kandungan / Aktiviti yang dilakukan',
        'improvement' => 'Penambahbaikan / Tindakan Susulan',
        'year' => 'Tahun',
        'category' => 'Kategori',
        'student_list' => 'Senarai Nama Pelajar yang terlibat',
        'evidence' => 'Evidens Pencapaian (Sijil atau Pingat)',
        'photos' => 'Gambar Aktiviti (min 3)',
        'submit' => 'Hantar Laporan',
        'home' => 'Laman Utama',
        'footer1' => 'Laporan ini akan disemak oleh pihak pentadbiran sekolah. Pastikan semua maklumat adalah benar dan tepat.',
        'footer2' => '© ' . date('Y') . ' Sekolah Kebangsaan Malaysia. Hak cipta terpelihara.',
        'placeholder_date' => 'Pilih tarikh',
        'placeholder_year' => 'Contoh: 2025',
        'placeholder_category' => 'Contoh: Sukan / Akademik / Unit Beruniform',
        'photo_text' => 'Gambar %d',
        'required_field' => 'Wajib',
        'example' => 'Contoh',
        'sec_basic' => 'Maklumat Asas',
        'sec_detail' => 'Butiran Aktiviti',
        'sec_people' => 'Peserta',
        'sec_files' => 'Lampiran',
        'step1' => 'Asas',
        'step2' => 'Aktiviti',
        'step3' => 'Peserta',
        'step4' => 'Lampiran',
        'cat_hint' => 'Pilih atau taip kategori',
        'evidence_hint' => 'PDF, JPG atau PNG',
        'submitting' => 'Menghantar...',
    ],
    'zh' => [
        'brand' => '活动报告',
        'brand_sub' => '提交表单',
        'title' => '学校活动报告表',
        'subtitle' => '请完整、准确填写所有信息',
        'date' => '活动日期',
        'participants' => '参与者',
        'objective' => '活动目标',
        'content' => '活动内容',
        'improvement' => '改进建议 / 后续行动',
        'year' => '学年',
        'category' => '类别',
        'student_list' => '参与学生名单',
        'evidence' => '成绩证明（证书或奖牌）',
        'photos' => '活动照片 (最少3张)',
        'submit' => '提交报告',
        'home' => '返回主页',
        'footer1' => '此报告将由校方审核，请确保所有资料属实。',
        'footer2' => '版权所有 © ' . date('Y') . ' 马来西亚国民学校',
        'placeholder_date' => '请选择日期',
        'placeholder_year' => '例如: 2025',
        'placeholder_category' => '例如: 运动 / 学术 / 制服团体',
        'photo_text' => '图片 %d',
        'required_field' => '必填',
        'example' => '例如',
        'sec_basic' => '基本信息',
        'sec_detail' => '活动详情',
        'sec_people' => '参与者',
        'sec_files' => '附件',
        'step1' => '基本',
        'step2' => '活动',
        'step3' => '人员',
        'step4' => '附件',
        'cat_hint' => '选择或输入类别',
        'evidence_hint' => 'PDF、JPG 或 PNG',
        'submitting' => '提交中...',
    ],
    'en' => [
        'brand' => 'Activity Report',
        'brand_sub' => 'Submission Form',
        'title' => 'School Activity Report Form',
        'subtitle' => 'Please fill in all information completely and accurately',
        'date' => 'Activity Date',
        'participants' => 'Participants',
        'objective' => 'Objective',
        'content' => 'Activity Content',
        'improvement' => 'Improvement / Follow-up Action',
        'year' => 'Year',
        'category' => 'Category',
        'student_list' => 'List of Participating Students',
        'evidence' => 'Achievement Evidence (Certificates or Medals)',
        'photos' => 'Activity Photos (min 3)',
        'submit' => 'Submit Report',
        'home' => 'Home',
        'footer1' => 'This report will be reviewed by the school administration. Please ensure all information is true and accurate.',
        'footer2' => '© ' . date('Y') . ' Sekolah Kebangsaan Malaysia. All rights reserved.',
        'placeholder_date' => 'Select date',
        'placeholder_year' => 'Example: 2025',
        'placeholder_category' => 'Example: Sports / Academic / Uniform Unit',
        'photo_text' => 'Photo %d',
        'required_field' => 'Required',
        'example' => 'Example',
        'sec_basic' => 'Basic Info',
        'sec_detail' => 'Activity Details',
        'sec_people' => 'Participants',
        'sec_files' => 'Attachments',
        'step1' => 'Basics',
        'step2' => 'Activity',
        'step3' => 'People',
        'step4' => 'Files',
        'cat_hint' => 'Select or type a category',
        'evidence_hint' => 'PDF, JPG or PNG',
        'submitting' => 'Submitting...',
    ],
];

$t = $texts[$lang];
$exDate = $lang === 'ms' ? '2025-03-15' : ($lang === 'zh' ? '2025年3月15日' : 'March 15, 2025');
$exPart = $lang === 'ms' ? 'Pelajar Tingkatan 5, Guru-guru' : ($lang === 'zh' ? '五年级学生，老师们' : 'Form 5 students, Teachers');
$exObj = $lang === 'ms' ? 'Meningkatkan semangat kerjasama dalam kalangan pelajar' : ($lang === 'zh' ? '提高学生之间的合作精神' : 'Enhancing teamwork spirit among students');
$exStud = $lang === 'ms' ? '1. Ahmad bin Ali, 2. Siti binti Abu, ...' : ($lang === 'zh' ? '1. 阿末阿里, 2. 茜蒂阿布, ...' : '1. Ahmad bin Ali, 2. Siti binti Abu, ...');
$exEvid = $lang === 'ms' ? 'Sijil penyertaan, gambar pingat' : ($lang === 'zh' ? '参与证书，奖牌照片' : 'Participation certificate, medal photos');
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="app-nav">
    <div class="container nav-inner">
        <a class="brand-lockup" href="index.php?lang=<?= urlencode($lang) ?>">
            <div class="brand-mark"><i class="bi bi-clipboard2-check-fill"></i></div>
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
                <a href="manual.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm d-none d-sm-inline-flex">
                    <i class="bi bi-book me-1"></i>Manual
                </a>
                <a href="index.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm">
                    <i class="bi bi-house-door me-1"></i><?= htmlspecialchars($t['home']) ?>
                </a>
            </div>
    </div>
</nav>

<div class="container page-shell">
    <div class="row justify-content-center">
        <div class="col-lg-10 animate-in">
            <div class="panel panel-accent">
                <div class="panel-header">
                    <span class="section-kicker"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($t['brand_sub']) ?></span>
                    <h1 class="mt-2" style="font-size:1.55rem"><?= htmlspecialchars($t['title']) ?></h1>
                    <p><?= htmlspecialchars($t['subtitle']) ?></p>
                </div>
                <div class="panel-body">
                    <div class="steps" aria-hidden="true">
                        <div class="step"><span class="step-num">1</span><span class="step-label"><?= htmlspecialchars($t['step1']) ?></span></div>
                        <div class="step"><span class="step-num">2</span><span class="step-label"><?= htmlspecialchars($t['step2']) ?></span></div>
                        <div class="step"><span class="step-num">3</span><span class="step-label"><?= htmlspecialchars($t['step3']) ?></span></div>
                        <div class="step"><span class="step-num">4</span><span class="step-label"><?= htmlspecialchars($t['step4']) ?></span></div>
                    </div>

                    <form action="submit_laporan.php?lang=<?= urlencode($lang) ?>" method="post" enctype="multipart/form-data" id="reportForm">
                        <div class="form-section">
                            <div class="form-section-title"><span class="dot"></span><?= htmlspecialchars($t['sec_basic']) ?></div>
                            <div class="row">
                                <div class="col-md-6 field-block">
                                    <label class="form-label required-star" for="tarikh_aktiviti">
                                        <i class="bi bi-calendar-event"></i><?= htmlspecialchars($t['date']) ?>
                                    </label>
                                    <input type="text" name="tarikh_aktiviti" id="tarikh_aktiviti" class="form-control"
                                           placeholder="<?= htmlspecialchars($t['placeholder_date']) ?>" required>
                                    <div class="help-text"><?= htmlspecialchars($t['example']) ?>: <?= htmlspecialchars($exDate) ?></div>
                                </div>
                                <div class="col-md-6 field-block">
                                    <label class="form-label required-star" for="tahun">
                                        <i class="bi bi-calendar3"></i><?= htmlspecialchars($t['year']) ?>
                                    </label>
                                    <input type="text" name="tahun" id="tahun" class="form-control"
                                           placeholder="<?= htmlspecialchars($t['placeholder_year']) ?>" required>
                                </div>
                            </div>
                            <div class="field-block mb-0">
                                <label class="form-label required-star" for="kategori">
                                    <i class="bi bi-tags"></i><?= htmlspecialchars($t['category']) ?>
                                </label>
                                <input type="text" name="kategori" id="kategori" class="form-control" list="kategoriList"
                                       placeholder="<?= htmlspecialchars($t['placeholder_category']) ?>" required>
                                <datalist id="kategoriList">
                                    <option value="Sukan">
                                    <option value="Akademik">
                                    <option value="Unit Beruniform">
                                    <option value="Sports">
                                    <option value="Academic">
                                    <option value="Uniform">
                                </datalist>
                                <div class="help-text"><?= htmlspecialchars($t['cat_hint']) ?></div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title"><span class="dot"></span><?= htmlspecialchars($t['sec_detail']) ?></div>
                            <div class="field-block">
                                <label class="form-label required-star" for="objektif">
                                    <i class="bi bi-bullseye"></i><?= htmlspecialchars($t['objective']) ?>
                                </label>
                                <textarea name="objektif" id="objektif" class="form-control" rows="3" required></textarea>
                                <div class="help-text"><?= htmlspecialchars($t['example']) ?>: <?= htmlspecialchars($exObj) ?></div>
                            </div>
                            <div class="field-block">
                                <label class="form-label required-star" for="kandungan">
                                    <i class="bi bi-list-task"></i><?= htmlspecialchars($t['content']) ?>
                                </label>
                                <textarea name="kandungan" id="kandungan" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="field-block mb-0">
                                <label class="form-label" for="tindakan">
                                    <i class="bi bi-arrow-repeat"></i><?= htmlspecialchars($t['improvement']) ?>
                                </label>
                                <textarea name="tindakan" id="tindakan" class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title"><span class="dot"></span><?= htmlspecialchars($t['sec_people']) ?></div>
                            <div class="field-block">
                                <label class="form-label required-star" for="peserta">
                                    <i class="bi bi-people"></i><?= htmlspecialchars($t['participants']) ?>
                                </label>
                                <input type="text" name="peserta" id="peserta" class="form-control" required>
                                <div class="help-text"><?= htmlspecialchars($t['example']) ?>: <?= htmlspecialchars($exPart) ?></div>
                            </div>
                            <div class="field-block mb-0">
                                <label class="form-label required-star" for="senarai_pelajar">
                                    <i class="bi bi-person-lines-fill"></i><?= htmlspecialchars($t['student_list']) ?>
                                </label>
                                <textarea name="senarai_pelajar" id="senarai_pelajar" class="form-control" rows="4" required></textarea>
                                <div class="help-text"><?= htmlspecialchars($t['example']) ?>: <?= htmlspecialchars($exStud) ?></div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="form-section-title"><span class="dot"></span><?= htmlspecialchars($t['sec_files']) ?></div>
                            <div class="field-block">
                                <label class="form-label" for="evidens">
                                    <i class="bi bi-trophy"></i><?= htmlspecialchars($t['evidence']) ?>
                                </label>
                                <input type="file" name="evidens" id="evidens" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="help-text"><?= htmlspecialchars($t['evidence_hint']) ?> · <?= htmlspecialchars($t['example']) ?>: <?= htmlspecialchars($exEvid) ?></div>
                            </div>
                            <div class="field-block mb-0">
                                <label class="form-label required-star">
                                    <i class="bi bi-images"></i><?= htmlspecialchars($t['photos']) ?>
                                </label>
                                <div class="photo-grid">
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <div class="photo-tile <?= $i <= 3 ? 'required-tile' : '' ?>"
                                             <?= $i <= 3 ? 'data-required="' . htmlspecialchars($t['required_field']) . '"' : '' ?>>
                                            <div class="photo-preview">
                                                <i class="bi bi-image"></i>
                                                <?= sprintf(htmlspecialchars($t['photo_text']), $i) ?>
                                            </div>
                                            <input type="file" name="gambar[]" accept="image/*" <?= $i <= 3 ? 'required' : '' ?>>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
                            <button type="submit" class="btn btn-accent btn-lg-soft flex-grow-1" id="submitBtn">
                                <i class="bi bi-send-fill me-2"></i><?= htmlspecialchars($t['submit']) ?>
                            </button>
                            <a href="index.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-lg-soft">
                                <i class="bi bi-x-lg me-2"></i><?= htmlspecialchars($t['home']) ?>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4 muted small px-2">
                <p class="mb-1"><?= htmlspecialchars($t['footer1']) ?></p>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ms.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/zh.js"></script>
<script src="assets/js/app.js"></script>
<script>
    const langMap = { ms: 'ms', zh: 'zh', en: 'default' };
    flatpickr('#tarikh_aktiviti', {
        dateFormat: 'Y-m-d',
        maxDate: 'today',
        locale: langMap['<?= $lang ?>'] || 'default'
    });

    document.getElementById('reportForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span><?= htmlspecialchars($t['submitting'], ENT_QUOTES) ?>';
    });
</script>
</body>
</html>
