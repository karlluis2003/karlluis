<?php
// download.php – force download of research file (CP or PC)

ini_set('display_errors', 1);
error_reporting(E_ALL);

/*
 * 1) Load auth.php (gives $pdo and $PROJECT_ROOT)
 */
$isLocal = strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
        || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false;

if ($isLocal) {
    require_once __DIR__ . '/../includes/auth.php';
} else {
    require_once __DIR__ . '/includes/auth.php';
}

// OPTIONAL: kung gusto mong naka-login lang pwedeng mag-download, i-uncomment:
// require_login();

/*
 * 2) Validate ID (?id=123)
 */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Invalid download request.');
}

/*
 * 3) Kuhanin yung record sa `research` table
 */
$stmt = $pdo->prepare("SELECT * FROM research WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r) {
    http_response_code(404);
    exit('File record not found.');
}

/*
 * 4) Hanapin kung anong column ang may filename
 */
$cols = $pdo->query("SHOW COLUMNS FROM research")->fetchAll(PDO::FETCH_COLUMN);

$candidates = [
    'filename',
    'file_name',
    'file',
    'file_path',
    'filepath',
    'pdf',
    'document',
    'doc_file',
    'research_file'
];

$fileCol = null;
foreach ($candidates as $c) {
    if (in_array($c, $cols, true)) {
        $fileCol = $c;
        break;
    }
}

if ($fileCol === null) {
    http_response_code(500);
    exit('No file column found in `research` table.');
}

$dbFilename = trim($r[$fileCol] ?? '');
if ($dbFilename === '') {
    http_response_code(500);
    exit('No filename stored for this research (column: ' . htmlspecialchars($fileCol) . ').');
}

/*
 * 5) Linisin yung filename galing DB
 *    – tanggalin leading slashes
 *    – kung may "uploads/..." sa simula, tanggalin yung "uploads/" kasi
 *      magdadagdag pa tayo ng /uploads/ sa path.
 */
$dbFilename = str_replace('\\', '/', $dbFilename); // windows style to unix
$dbFilename = ltrim($dbFilename, '/');             // remove leading /

// kung "uploads/xxx.pdf" ang laman sa DB, gawing "xxx.pdf" lang
if (strpos($dbFilename, 'uploads/') === 0) {
    $dbFilename = substr($dbFilename, strlen('uploads/'));
}

/*
 * 6) Buoin full path sa uploads folder
 *    LOCAL: C:\xampp\htdocs\trimex_archive\uploads\<filename>
 *    LIVE:  /home/.../public_html/uploads/<filename>
 */
$filepath = $PROJECT_ROOT . '/uploads/' . $dbFilename;

if (!is_file($filepath)) {
    http_response_code(404);
    exit('File not found on server: ' . htmlspecialchars($dbFilename));
}

/*
 * 7) Gawa ng download filename based sa title
 */
$title = '';
if (array_key_exists('title', $r)) {
    $title = trim($r['title'] ?? '');
}

$titleSafe = preg_replace('/[^A-Za-z0-9_\- ]/', '', $title);
if ($titleSafe === '') {
    $titleSafe = 'research_' . $id;
}

$ext = pathinfo($dbFilename, PATHINFO_EXTENSION);
if ($ext === '') {
    $ext = 'pdf';
}
$downloadName = $titleSafe . '.' . $ext;

/*
 * 8) Linisin buffer at isend yung file (force download)
 */
if (ob_get_length()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

readfile($filepath);
exit;
