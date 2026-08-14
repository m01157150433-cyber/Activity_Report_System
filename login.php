<?php
session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_laporan.php');
    exit;
}

$error = '';
$lang = $_GET['lang'] ?? 'en';
if (!in_array($lang, ['ms', 'zh', 'en'], true)) {
    $lang = 'en';
}

$texts = [
    'en' => [
        'username' => 'Username',
        'password' => 'Password',
        'login' => 'Sign In',
        'error_wrong_pw' => 'Wrong password',
        'error_no_account' => 'Account does not exist',
        'title' => 'Admin Login',
        'subtitle' => 'Sign in to manage activity reports',
        'back_home' => 'Back to Home',
        'secure' => 'Secure admin access',
    ],
    'ms' => [
        'username' => 'Nama Pengguna',
        'password' => 'Katalaluan',
        'login' => 'Log Masuk',
        'error_wrong_pw' => 'Katalaluan salah',
        'error_no_account' => 'Akaun tidak wujud',
        'title' => 'Log Masuk Admin',
        'subtitle' => 'Log masuk untuk mengurus laporan aktiviti',
        'back_home' => 'Kembali ke Laman Utama',
        'secure' => 'Akses admin yang selamat',
    ],
    'zh' => [
        'username' => '用户名',
        'password' => '密码',
        'login' => '登录',
        'error_wrong_pw' => '密码错误',
        'error_no_account' => '帐号不存在',
        'title' => '管理员登录',
        'subtitle' => '登录以管理活动报告',
        'back_home' => '返回主页',
        'secure' => '安全的管理员入口',
    ],
];

$t = $texts[$lang];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/db.php';
    $conn = db_connect();

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT password FROM admin_user WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hashed_pw);
        $stmt->fetch();

        if (password_verify($password, $hashed_pw)) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin_laporan.php?lang=' . urlencode($lang));
            exit;
        }
        $error = $t['error_wrong_pw'];
    } else {
        $error = $t['error_no_account'];
    }

    $stmt->close();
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
<div class="auth-page">
    <div class="auth-card">
        <div class="d-flex justify-content-end mb-3">
            <div class="lang-switch">
                <a href="?lang=ms" class="<?= $lang === 'ms' ? 'active' : '' ?>">BM</a>
                <a href="?lang=zh" class="<?= $lang === 'zh' ? 'active' : '' ?>">CH</a>
                <a href="?lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-body">
                <div class="auth-head">
                    <div class="brand-mark"><i class="bi bi-shield-lock-fill"></i></div>
                    <h1><?= htmlspecialchars($t['title']) ?></h1>
                    <p><?= htmlspecialchars($t['subtitle']) ?></p>
                </div>

                <?php if ($error): ?>
                    <div class="alert-soft danger mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="?lang=<?= htmlspecialchars($lang) ?>" autocomplete="on">
                    <div class="field-block">
                        <label class="form-label" for="username"><?= htmlspecialchars($t['username']) ?></label>
                        <div class="input-shell">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" id="username" name="username" class="form-control"
                                   value="admin"
                                   placeholder="<?= htmlspecialchars($t['username']) ?>" required autofocus>
                        </div>
                    </div>

                    <div class="field-block">
                        <label class="form-label" for="password"><?= htmlspecialchars($t['password']) ?></label>
                        <div class="input-shell has-toggle">
                            <i class="bi bi-key input-icon"></i>
                            <input type="password" id="password" name="password" class="form-control"
                                   value="admin123"
                                   placeholder="<?= htmlspecialchars($t['password']) ?>" required>
                            <button type="button" class="password-toggle" data-password-toggle="#password" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 btn-lg-soft mb-2">
                        <i class="bi bi-box-arrow-in-right me-2"></i><?= htmlspecialchars($t['login']) ?>
                    </button>
                    <a href="index.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-ghost w-100">
                        <i class="bi bi-arrow-left me-2"></i><?= htmlspecialchars($t['back_home']) ?>
                    </a>
                </form>

                <p class="text-center muted small mt-3 mb-0">
                    <i class="bi bi-lock-fill me-1"></i><?= htmlspecialchars($t['secure']) ?>
                </p>
            </div>
        </div>
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
