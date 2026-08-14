<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'ms';
}

$text = [
    'ms' => [
        'brand' => 'Panel Admin',
        'brand_sub' => 'Pengurusan Laporan',
        'title' => 'Senarai Laporan Aktiviti Sekolah',
        'subtitle' => 'Pantau, cari dan kemaskini laporan aktiviti',
        'calendar' => 'Kalender Aktiviti',
        'list' => 'Semua Laporan',
        'logout' => 'Log Keluar',
        'user' => 'Admin',
        'edit' => 'Edit',
        'delete' => 'Padam',
        'confirm_delete' => 'Padam laporan ini?',
        'th_tarikh' => 'Tarikh',
        'th_peserta' => 'Peserta',
        'th_kategori' => 'Kategori',
        'th_tahun' => 'Tahun',
        'th_tindakan' => 'Tindakan',
        'search' => 'Carian',
        'length' => 'Papar _MENU_ rekod',
        'info' => 'Menunjukkan _START_ hingga _END_ dari _TOTAL_ rekod',
        'no_records' => 'Tiada rekod ditemui',
        'first' => 'Pertama',
        'last' => 'Akhir',
        'next' => 'Seterusnya',
        'prev' => 'Sebelumnya',
        'stat_total' => 'Jumlah Laporan',
        'stat_month' => 'Bulan Ini',
        'stat_sukan' => 'Sukan',
        'stat_akademik' => 'Akademik',
        'export' => 'Eksport Excel',
        'new_report' => 'Laman Utama',
    ],
    'zh' => [
        'brand' => '管理面板',
        'brand_sub' => '报告管理',
        'title' => '学校活动报告列表',
        'subtitle' => '监控、搜索并更新活动报告',
        'calendar' => '活动日历',
        'list' => '全部报告',
        'logout' => '登出',
        'user' => '管理员',
        'edit' => '编辑',
        'delete' => '删除',
        'confirm_delete' => '确定删除此报告？',
        'th_tarikh' => '活动日期',
        'th_peserta' => '参与者',
        'th_kategori' => '类别',
        'th_tahun' => '年份',
        'th_tindakan' => '操作',
        'search' => '搜索',
        'length' => '显示 _MENU_ 条记录',
        'info' => '显示第 _START_ 到 _END_ 条，共 _TOTAL_ 条',
        'no_records' => '没有找到记录',
        'first' => '首页',
        'last' => '末页',
        'next' => '下一页',
        'prev' => '上一页',
        'stat_total' => '报告总数',
        'stat_month' => '本月',
        'stat_sukan' => '运动',
        'stat_akademik' => '学术',
        'export' => '导出 Excel',
        'new_report' => '主页',
    ],
    'en' => [
        'brand' => 'Admin Panel',
        'brand_sub' => 'Report Management',
        'title' => 'School Activity Report List',
        'subtitle' => 'Monitor, search, and update activity reports',
        'calendar' => 'Activity Calendar',
        'list' => 'All Reports',
        'logout' => 'Logout',
        'user' => 'Admin',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'confirm_delete' => 'Are you sure to delete this report?',
        'th_tarikh' => 'Date',
        'th_peserta' => 'Participant',
        'th_kategori' => 'Category',
        'th_tahun' => 'Year',
        'th_tindakan' => 'Actions',
        'search' => 'Search',
        'length' => 'Show _MENU_ records',
        'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
        'no_records' => 'No records found',
        'first' => 'First',
        'last' => 'Last',
        'next' => 'Next',
        'prev' => 'Previous',
        'stat_total' => 'Total Reports',
        'stat_month' => 'This Month',
        'stat_sukan' => 'Sports',
        'stat_akademik' => 'Academic',
        'export' => 'Export Excel',
        'new_report' => 'Home',
    ],
];
$t = $text[$lang];

require_once __DIR__ . '/includes/db.php';
$conn = db_connect();
$events = [];
$rows = [];
$stats = ['total' => 0, 'month' => 0, 'sukan' => 0, 'akademik' => 0];

function kategori_badge_class(string $kategori): string
{
    $k = strtolower(trim($kategori));
    if (in_array($k, ['sukan', 'sports'], true)) {
        return 'badge-sukan';
    }
    if (in_array($k, ['akademik', 'academic'], true)) {
        return 'badge-akademik';
    }
    if (in_array($k, ['unit beruniform', 'uniform'], true)) {
        return 'badge-uniform';
    }
    return 'badge-other';
}

$res = $conn->query('SELECT * FROM laporan_sekolah ORDER BY tarikh_hantar DESC');
if ($res) {
    $monthPrefix = date('Y-m');
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
        $stats['total']++;
        $kat = strtolower(trim($row['kategori'] ?? ''));
        if (in_array($kat, ['sukan', 'sports'], true)) {
            $stats['sukan']++;
        }
        if (in_array($kat, ['akademik', 'academic'], true)) {
            $stats['akademik']++;
        }
        if (!empty($row['tarikh_aktiviti']) && str_starts_with($row['tarikh_aktiviti'], $monthPrefix)) {
            $stats['month']++;
        }

        $color = match ($kat) {
            'sukan', 'sports' => '#b42318',
            'akademik', 'academic' => '#175cd3',
            'unit beruniform', 'uniform' => '#067647',
            default => '#b54708',
        };
        $events[] = [
            'title' => $row['peserta'],
            'start' => $row['tarikh_aktiviti'],
            'url' => "edit_laporan.php?id={$row['id']}&lang={$lang}",
            'color' => $color,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="app-nav">
    <div class="container nav-inner">
        <a class="brand-lockup" href="admin_laporan.php?lang=<?= urlencode($lang) ?>">
            <div class="brand-mark"><i class="bi bi-speedometer2"></i></div>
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
            <span class="user-chip"><i class="bi bi-person-circle"></i><?= htmlspecialchars($t['user']) ?></span>
            <a href="manual.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm d-none d-md-inline-flex">
                <i class="bi bi-book me-1"></i>Manual
            </a>
            <a href="index.php?lang=<?= urlencode($lang) ?>" class="btn btn-ghost btn-sm"><?= htmlspecialchars($t['new_report']) ?></a>
            <a href="logout.php" class="btn btn-danger-soft btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i><?= htmlspecialchars($t['logout']) ?>
            </a>
        </div>
    </div>
</nav>

<div class="container page-shell">
    <div class="page-hero">
        <div>
            <span class="section-kicker"><i class="bi bi-grid-1x2"></i> <?= htmlspecialchars($t['brand_sub']) ?></span>
            <h1><?= htmlspecialchars($t['title']) ?></h1>
            <p class="muted mb-0"><?= htmlspecialchars($t['subtitle']) ?></p>
        </div>
        <?php if (file_exists(__DIR__ . '/export_excel.php')): ?>
            <a href="export_excel.php?lang=<?= urlencode($lang) ?>" class="btn btn-outline-brand">
                <i class="bi bi-file-earmark-excel me-1"></i><?= htmlspecialchars($t['export']) ?>
            </a>
        <?php endif; ?>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-collection"></i></div>
            <div class="stat-label"><?= htmlspecialchars($t['stat_total']) ?></div>
            <div class="stat-value"><?= (int) $stats['total'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-calendar-month"></i></div>
            <div class="stat-label"><?= htmlspecialchars($t['stat_month']) ?></div>
            <div class="stat-value"><?= (int) $stats['month'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-trophy"></i></div>
            <div class="stat-label"><?= htmlspecialchars($t['stat_sukan']) ?></div>
            <div class="stat-value"><?= (int) $stats['sukan'] ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <div class="stat-label"><?= htmlspecialchars($t['stat_akademik']) ?></div>
            <div class="stat-value"><?= (int) $stats['akademik'] ?></div>
        </div>
    </div>

    <div class="panel mb-4 animate-in">
        <div class="panel-header d-flex align-items-center justify-content-between">
            <div>
                <h2 style="font-size:1.15rem;margin:0"><?= htmlspecialchars($t['calendar']) ?></h2>
            </div>
            <i class="bi bi-calendar3 muted"></i>
        </div>
        <div class="panel-body">
            <div id="calendar"></div>
        </div>
    </div>

    <div class="panel table-panel animate-in">
        <div class="panel-header">
            <h2 style="font-size:1.15rem;margin:0"><?= htmlspecialchars($t['list']) ?></h2>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="laporanTable" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th><?= htmlspecialchars($t['th_tarikh']) ?></th>
                            <th><?= htmlspecialchars($t['th_peserta']) ?></th>
                            <th><?= htmlspecialchars($t['th_kategori']) ?></th>
                            <th><?= htmlspecialchars($t['th_tahun']) ?></th>
                            <th><?= htmlspecialchars($t['th_tindakan']) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row):
                        $id = (int) $row['id'];
                        $tarikh = htmlspecialchars($row['tarikh_aktiviti'] ?? '');
                        $peserta = htmlspecialchars($row['peserta'] ?? '');
                        $kategori = htmlspecialchars($row['kategori'] ?? '');
                        $tahun = htmlspecialchars($row['tahun'] ?? '');
                        $badge = kategori_badge_class($row['kategori'] ?? '');
                        ?>
                        <tr>
                            <td><span class="fw-semibold"><?= $tarikh ?></span></td>
                            <td><?= $peserta ?></td>
                            <td><span class="badge-cat <?= $badge ?>"><?= $kategori ?></span></td>
                            <td><?= $tahun ?></td>
                            <td class="text-nowrap">
                                <a href="edit_laporan.php?id=<?= $id ?>&lang=<?= urlencode($lang) ?>" class="btn btn-sm btn-brand">
                                    <i class="bi bi-pencil-square"></i> <?= htmlspecialchars($t['edit']) ?>
                                </a>
                                <a href="delete_laporan.php?id=<?= $id ?>&lang=<?= urlencode($lang) ?>"
                                   class="btn btn-sm btn-danger-soft"
                                   onclick="return confirm('<?= htmlspecialchars($t['confirm_delete'], ENT_QUOTES) ?>')">
                                    <i class="bi bi-trash"></i> <?= htmlspecialchars($t['delete']) ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        height: 'auto',
        locale: '<?= $lang === 'zh' ? 'zh-cn' : $lang ?>',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listMonth'
        },
        events: <?= json_encode($events, JSON_UNESCAPED_UNICODE) ?>,
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            if (info.event.url) window.location.href = info.event.url;
        }
    });
    calendar.render();

    $('#laporanTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            search: "<?= $t['search'] ?>:",
            lengthMenu: "<?= $t['length'] ?>",
            info: "<?= $t['info'] ?>",
            zeroRecords: "<?= $t['no_records'] ?>",
            paginate: {
                first: "<?= $t['first'] ?>",
                last: "<?= $t['last'] ?>",
                next: "<?= $t['next'] ?>",
                previous: "<?= $t['prev'] ?>"
            }
        }
    });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
