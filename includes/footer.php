<?php
/**
 * Shared site footer — copyright & manual link
 * Expects optional $lang (ms|zh|en)
 */
$__lang = $lang ?? ($_GET['lang'] ?? 'ms');
if (!in_array($__lang, ['ms', 'zh', 'en'], true)) {
    $__lang = 'ms';
}
$__manual_labels = [
    'ms' => 'Manual Pengguna',
    'zh' => '使用手册',
    'en' => 'User Manual',
];
$__manual = $__manual_labels[$__lang];
$__year = date('Y');
?>
<footer class="site-footer">
    <div class="container site-footer-inner">
        <p class="mb-1">
            © <?= $__year ?> · Developed by <strong>khorenming</strong>
        </p>
        <p class="mb-0 site-footer-links">
            <a href="manual.php?lang=<?= urlencode($__lang) ?>"><i class="bi bi-book me-1"></i><?= htmlspecialchars($__manual) ?></a>
            <span class="sep">·</span>
            <a href="index.php?lang=<?= urlencode($__lang) ?>">Home</a>
        </p>
    </div>
</footer>
