<?php
session_start();

$lang = $_GET['lang'] ?? 'ms';
if (!in_array($lang, ['ms', 'zh', 'en'])) {
    $lang = 'ms';
}

$messages = [
    'ms' => [
        'db_error' => '❌ Gagal sambung DB: ',
        'data_incomplete' => '❌ Data tidak lengkap. Pastikan semua medan wajib diisi.',
        'upload_error' => '❌ Ralat semasa memuat naik fail: ',
        'upload_invalid_type' => '❌ Jenis fail tidak sah.',
        'upload_too_large' => '❌ Saiz fail terlalu besar.',
        'save_success' => '✅ Laporan berjaya dihantar!',
        'save_error' => '❌ Ralat semasa simpan ke pangkalan data: ',
        'back_link' => '← Kembali ke borang',
        'method_not_allowed' => '❌ Kaedah tidak dibenarkan. Hanya POST dibenarkan.',
    ],
    'zh' => [
        'db_error' => '❌ 数据库连接失败：',
        'data_incomplete' => '❌ 数据不完整。请确保所有必填项都已填写。',
        'upload_error' => '❌ 文件上传错误：',
        'upload_invalid_type' => '❌ 文件类型无效。',
        'upload_too_large' => '❌ 文件大小过大。',
        'save_success' => '✅ 报告提交成功！',
        'save_error' => '❌ 保存到数据库时出错：',
        'back_link' => '← 返回表单',
        'method_not_allowed' => '❌ 不允许的请求方法。仅允许 POST。',
    ],
    'en' => [
        'db_error' => '❌ Failed to connect to DB: ',
        'data_incomplete' => '❌ Incomplete data. Please fill all required fields.',
        'upload_error' => '❌ File upload error: ',
        'upload_invalid_type' => '❌ Invalid file type.',
        'upload_too_large' => '❌ File size too large.',
        'save_success' => '✅ Report submitted successfully!',
        'save_error' => '❌ Error saving to database: ',
        'back_link' => '← Back to form',
        'method_not_allowed' => '❌ Method not allowed. Only POST is allowed.',
    ],
];

$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
$allowed_mimes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'pdf' => 'application/pdf',
];
$max_file_size = 10 * 1024 * 1024;

function uploadFile($file, $prefix, $upload_dir, $allowed_extensions, $allowed_mimes, $max_file_size, &$error_msg, $lang_msgs) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_msg = $lang_msgs['upload_error'] . $file['error'];
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions)) {
        $error_msg = $lang_msgs['upload_invalid_type'];
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!isset($allowed_mimes[$ext]) || $mime !== $allowed_mimes[$ext]) {
        $error_msg = $lang_msgs['upload_invalid_type'] . " (Invalid MIME)";
        return null;
    }
    if ($file['size'] > $max_file_size) {
        $error_msg = $lang_msgs['upload_too_large'];
        return null;
    }
    $filename = $upload_dir . $prefix . uniqid() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $filename)) {
        $error_msg = $lang_msgs['upload_error'] . 'move_uploaded_file failed';
        return null;
    }
    return basename($filename);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    die($messages[$lang]['method_not_allowed']);
}

require_once __DIR__ . '/includes/db.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die($messages[$lang]['db_error'] . $conn->connect_error);
}
$conn->set_charset(DB_CHARSET);

$required_fields = ['tarikh_aktiviti', 'tahun', 'kategori', 'peserta', 'objektif', 'kandungan', 'senarai_pelajar'];
$form_data = [];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        die($messages[$lang]['data_incomplete']);
    }
    $form_data[$field] = trim($_POST[$field]);
}
$form_data['tindakan'] = $_POST['tindakan'] ?? '';

$upload_dir = __DIR__ . "/uploads/";
if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
    die($messages[$lang]['upload_error'] . 'Cannot create upload directory.');
}

$error_msg = '';
$evidens_path = null;
if (isset($_FILES['evidens']) && !empty($_FILES['evidens']['name'])) {
    $evidens_path = uploadFile($_FILES['evidens'], 'evidens_', $upload_dir, $allowed_extensions, $allowed_mimes, $max_file_size, $error_msg, $messages[$lang]);
    if (!$evidens_path) {
        die($error_msg);
    }
}

$gambar_paths = [];
if (isset($_FILES['gambar']) && is_array($_FILES['gambar']['name'])) {
    foreach ($_FILES['gambar']['name'] as $key => $name) {
        if (empty($name)) continue;
        $file = [
            'name' => $_FILES['gambar']['name'][$key],
            'type' => $_FILES['gambar']['type'][$key],
            'tmp_name' => $_FILES['gambar']['tmp_name'][$key],
            'error' => $_FILES['gambar']['error'][$key],
            'size' => $_FILES['gambar']['size'][$key],
        ];
        $path = uploadFile($file, 'gambar_', $upload_dir, $allowed_extensions, $allowed_mimes, $max_file_size, $error_msg, $messages[$lang]);
        if (!$path) {
            die($error_msg);
        }
        $gambar_paths[] = $path;
    }
}
$gambar_serialized = json_encode($gambar_paths);

$stmt = $conn->prepare("INSERT INTO laporan_sekolah (tarikh_aktiviti, tahun, kategori, peserta, objektif, kandungan, tindakan, senarai_pelajar, evidens_path, gambar_paths) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die($messages[$lang]['save_error'] . $conn->error);
}

$stmt->bind_param(
    "ssssssssss", 
    $form_data['tarikh_aktiviti'], $form_data['tahun'], $form_data['kategori'], $form_data['peserta'], 
    $form_data['objektif'], $form_data['kandungan'], $form_data['tindakan'], $form_data['senarai_pelajar'], 
    $evidens_path, $gambar_serialized
);

if ($stmt->execute()) {
    // ✅ 成功写入数据库后，重定向到 success.php
    header("Location: success.php?lang=" . urlencode($lang));
    exit;
} else {
    echo $messages[$lang]['save_error'] . $stmt->error;
}

$stmt->close();
$conn->close();
?>
