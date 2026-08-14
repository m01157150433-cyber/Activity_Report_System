<?php
$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

$text = [
    'ms' => [
        'success' => 'Laporan berjaya dihantar!',
        'desc' => 'Maklumat anda telah direkod. Terima kasih atas penyerahan laporan.',
        'back' => 'Kembali ke Laman Utama',
        'another' => 'Hantar Laporan Lain',
        'title' => 'Berjaya',
    ],
    'zh' => [
        'success' => '报告提交成功！',
        'desc' => '您的信息已记录。感谢提交报告。',
        'back' => '返回主页',
        'another' => '再提交一份报告',
        'title' => '提交成功',
    ],
    'en' => [
        'success' => 'Report submitted successfully!',
        'desc' => 'Your information has been recorded. Thank you for submitting the report.',
        'back' => 'Back to Home',
        'another' => 'Submit Another Report',
        'title' => 'Success',
    ],
];

$t = $text[$lang];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
    <script>
        history.pushState(null, null, location.href);
        window.onpopstate = function () { history.go(1); };
    </script>
</head>
<body>
<div class="success-page">
    <div class="panel success-card">
        <div class="success-icon"><i class="bi bi-check-lg"></i></div>
        <h1><?= htmlspecialchars($t['success']) ?></h1>
        <p><?= htmlspecialchars($t['desc']) ?></p>
        <div class="d-grid gap-2">
            <button class="btn btn-brand btn-lg-soft" type="button" onclick="location.replace('index.php?lang=<?= urlencode($lang) ?>')">
                <i class="bi bi-house-door me-2"></i><?= htmlspecialchars($t['back']) ?>
            </button>
            <a class="btn btn-ghost" href="laporan_bilingual.php?lang=<?= urlencode($lang) ?>">
                <i class="bi bi-plus-circle me-2"></i><?= htmlspecialchars($t['another']) ?>
            </a>
        </div>
    </div>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</div>
</body>
</html>
