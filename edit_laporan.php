<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/db.php';
$conn = db_connect();

$lang = $_GET['lang'] ?? 'ms';
$lang = in_array($lang, ['ms', 'zh', 'en'], true) ? $lang : 'ms';

$text = [
    'ms' => [
        'brand' => 'Kemaskini Laporan',
        'brand_sub' => 'Edit Rekod',
        'title' => 'Kemaskini Laporan',
        'subtitle' => 'Perbaiki maklumat laporan yang dipilih',
        'update' => 'Simpan Perubahan',
        'cancel' => 'Batal',
        'label_peserta' => 'Peserta',
        'label_objektif' => 'Objektif',
        'label_kandungan' => 'Kandungan',
        'label_tindakan' => 'Tindakan',
        'label_senarai' => 'Senarai Pelajar',
        'label_kategori' => 'Kategori',
        'label_tahun' => 'Tahun',
        'label_tarikh' => 'Tarikh Aktiviti',
        'back' => 'Kembali',
        'sec_info' => 'Maklumat Laporan',
    ],
    'zh' => [
        'brand' => '编辑报告',
        'brand_sub' => '更新记录',
        'title' => '编辑报告',
        'subtitle' => '更新所选报告信息',
        'update' => '保存更改',
        'cancel' => '取消',
        'label_peserta' => '参与者',
        'label_objektif' => '目标',
        'label_kandungan' => '内容',
        'label_tindakan' => '改进/后续',
        'label_senarai' => '学生名单',
        'label_kategori' => '类别',
        'label_tahun' => '年份',
        'label_tarikh' => '活动日期',
        'back' => '返回',
        'sec_info' => '报告信息',
    ],
    'en' => [
        'brand' => 'Edit Report',
        'brand_sub' => 'Update Record',
        'title' => 'Edit Report',
        'subtitle' => 'Update the selected report details',
        'update' => 'Save Changes',
        'cancel' => 'Cancel',
        'label_peserta' => 'Participant',
        'label_objektif' => 'Objective',
        'label_kandungan' => 'Content',
        'label_tindakan' => 'Improvement',
        'label_senarai' => 'Student List',
        'label_kategori' => 'Category',
        'label_tahun' => 'Year',
        'label_tarikh' => 'Activity Date',
        'back' => 'Back',
        'sec_info' => 'Report Info',
    ],
];
$t = $text[$lang];

if (isset($_POST['update'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $peserta = $_POST['peserta'] ?? '';
    $objektif = $_POST['objektif'] ?? '';
    $kandungan = $_POST['kandungan'] ?? '';
    $tindakan = $_POST['tindakan'] ?? '';
    $senarai = $_POST['senarai_pelajar'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $tahun = $_POST['tahun'] ?? '';

    $stmt = $conn->prepare('UPDATE laporan_sekolah SET peserta=?, objektif=?, kandungan=?, tindakan=?, senarai_pelajar=?, kategori=?, tahun=? WHERE id=?');
    $stmt->bind_param('sssssssi', $peserta, $objektif, $kandungan, $tindakan, $senarai, $kategori, $tahun, $id);
    $stmt->execute();

    header('Location: admin_laporan.php?lang=' . urlencode($lang));
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID tidak sah');
}
$id = (int) $_GET['id'];

$stmt = $conn->prepare('SELECT * FROM laporan_sekolah WHERE id=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die('Rekod tidak dijumpai');
}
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
        <a class="brand-lockup" href="admin_laporan.php?lang=<?= urlencode($lang) ?>">
            <div class="brand-mark"><i class="bi bi-pencil-square"></i></div>
            <div class="brand-text">
                <strong><?= htmlspecialchars($t['brand']) ?></strong>
                <span><?= htmlspecialchars($t['brand_sub']) ?></span>
            </div>
        </a>
        <div class="nav-actions">
            <div class="lang-switch">
                <a href="?id=<?= $id ?>&lang=ms" class="<?= $lang === 'ms' ? 'active' : '' ?>">BM</a>
                <a href="?id=<?= $id ?>&lang=zh" class="<?= $lang === 'zh' ? 'active' : '' ?>">CH</a>
                <a href="?id=<?= $id ?>&lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
            </div>
            <a href="admin_laporan.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm">
                <i class="bi bi-arrow-left me-1"></i><?= htmlspecialchars($t['back']) ?>
            </a>
        </div>
    </div>
</nav>

<div class="container page-shell">
    <div class="row justify-content-center">
        <div class="col-lg-8 animate-in">
            <div class="panel panel-accent">
                <div class="panel-header">
                    <span class="section-kicker"><i class="bi bi-sliders"></i> <?= htmlspecialchars($t['sec_info']) ?></span>
                    <h1 class="mt-2" style="font-size:1.5rem"><?= htmlspecialchars($t['title']) ?></h1>
                    <p><?= htmlspecialchars($t['subtitle']) ?></p>
                    <?php if (!empty($data['tarikh_aktiviti'])): ?>
                        <p class="mb-0 mt-2">
                            <span class="badge-cat badge-other">
                                <i class="bi bi-calendar-event me-1"></i>
                                <?= htmlspecialchars($t['label_tarikh']) ?>: <?= htmlspecialchars($data['tarikh_aktiviti']) ?>
                            </span>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="panel-body">
                    <form method="post">
                        <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

                        <div class="row">
                            <div class="col-md-8 field-block">
                                <label class="form-label" for="peserta">
                                    <i class="bi bi-people"></i><?= htmlspecialchars($t['label_peserta']) ?>
                                </label>
                                <input type="text" id="peserta" name="peserta" class="form-control"
                                       value="<?= htmlspecialchars($data['peserta']) ?>" required>
                            </div>
                            <div class="col-md-4 field-block">
                                <label class="form-label" for="tahun">
                                    <i class="bi bi-calendar3"></i><?= htmlspecialchars($t['label_tahun']) ?>
                                </label>
                                <input type="text" id="tahun" name="tahun" class="form-control"
                                       value="<?= htmlspecialchars($data['tahun']) ?>" required>
                            </div>
                        </div>

                        <div class="field-block">
                            <label class="form-label" for="kategori">
                                <i class="bi bi-tags"></i><?= htmlspecialchars($t['label_kategori']) ?>
                            </label>
                            <input type="text" id="kategori" name="kategori" class="form-control" list="kategoriList"
                                   value="<?= htmlspecialchars($data['kategori']) ?>" required>
                            <datalist id="kategoriList">
                                <option value="Sukan">
                                <option value="Akademik">
                                <option value="Unit Beruniform">
                                <option value="Sports">
                                <option value="Academic">
                                <option value="Uniform">
                            </datalist>
                        </div>

                        <div class="field-block">
                            <label class="form-label" for="objektif">
                                <i class="bi bi-bullseye"></i><?= htmlspecialchars($t['label_objektif']) ?>
                            </label>
                            <textarea id="objektif" name="objektif" class="form-control" rows="3" required><?= htmlspecialchars($data['objektif']) ?></textarea>
                        </div>

                        <div class="field-block">
                            <label class="form-label" for="kandungan">
                                <i class="bi bi-list-task"></i><?= htmlspecialchars($t['label_kandungan']) ?>
                            </label>
                            <textarea id="kandungan" name="kandungan" class="form-control" rows="4" required><?= htmlspecialchars($data['kandungan']) ?></textarea>
                        </div>

                        <div class="field-block">
                            <label class="form-label" for="tindakan">
                                <i class="bi bi-arrow-repeat"></i><?= htmlspecialchars($t['label_tindakan']) ?>
                            </label>
                            <textarea id="tindakan" name="tindakan" class="form-control" rows="3"><?= htmlspecialchars($data['tindakan']) ?></textarea>
                        </div>

                        <div class="field-block">
                            <label class="form-label" for="senarai_pelajar">
                                <i class="bi bi-person-lines-fill"></i><?= htmlspecialchars($t['label_senarai']) ?>
                            </label>
                            <textarea id="senarai_pelajar" name="senarai_pelajar" class="form-control" rows="4" required><?= htmlspecialchars($data['senarai_pelajar']) ?></textarea>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-2 mt-2">
                            <button name="update" type="submit" class="btn btn-brand btn-lg-soft flex-grow-1">
                                <i class="bi bi-check2-circle me-2"></i><?= htmlspecialchars($t['update']) ?>
                            </button>
                            <a href="admin_laporan.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-lg-soft">
                                <?= htmlspecialchars($t['cancel']) ?>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
