<?php
// 서버 공통 기능: 설정 읽기, 데이터베이스, 표 만들기, 로그인 · 보안, 사진 저장, 문자 보내기
declare(strict_types=1);

const LISTING_TYPES = ['상가', '빌딩', '아파트', '단독주택', '토지'];
const LISTING_DEALS = ['매매', '전세', '월세'];
const LISTING_STATUS = ['open' => '공개', 'hidden' => '숨김', 'done' => '거래완료'];
const UPLOAD_DIR = __DIR__ . '/../uploads';
const MAX_PHOTO_BYTES = 15 * 1024 * 1024;

function config(): array
{
    static $c = null;
    if ($c === null) {
        $file = __DIR__ . '/config.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('설정 파일(private/config.php)이 없습니다. private/config.sample.php 를 복사해 만들어 주세요.');
        }
        $c = require $file;
    }
    return $c;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config()['db'];
        if (str_starts_with($c['dsn'], 'sqlite:')) {
            $dir = dirname(substr($c['dsn'], 7));
            if (!is_dir($dir)) mkdir($dir, 0775, true);
        }
        $pdo = new PDO($c['dsn'], $c['user'] ?? null, $c['pass'] ?? null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        if (is_sqlite()) $pdo->exec('PRAGMA foreign_keys = ON');
    }
    return $pdo;
}

function is_sqlite(): bool
{
    return db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

// 표 만들기(이미 있으면 건너뜀). MySQL과 SQLite 둘 다 되게 씀
function migrate(): void
{
    $id = is_sqlite() ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY';
    $ref = is_sqlite() ? 'INTEGER' : 'INT UNSIGNED';
    $tail = is_sqlite() ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $sql = [
        "CREATE TABLE IF NOT EXISTS users (
            id $id, username VARCHAR(50) NOT NULL UNIQUE, name VARCHAR(50) NOT NULL,
            password_hash VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS listings (
            id $id, type VARCHAR(10) NOT NULL, deal VARCHAR(10) NOT NULL, place VARCHAR(100) NOT NULL DEFAULT '',
            title VARCHAR(150) NOT NULL, price VARCHAR(100) NOT NULL DEFAULT '', info VARCHAR(200) NOT NULL DEFAULT '',
            specs TEXT, description TEXT, status VARCHAR(10) NOT NULL DEFAULT 'open',
            address VARCHAR(200) NOT NULL DEFAULT '', lat DOUBLE NULL, lng DOUBLE NULL,
            created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS photos (
            id $id, listing_id $ref NOT NULL, file VARCHAR(100) NOT NULL, sort INT NOT NULL DEFAULT 0,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE)$tail",
        "CREATE TABLE IF NOT EXISTS inquiries (
            id $id, listing_id $ref NULL, listing_title VARCHAR(150) NOT NULL DEFAULT '',
            name VARCHAR(50) NOT NULL, phone VARCHAR(30) NOT NULL, kind VARCHAR(20) NOT NULL DEFAULT '',
            want VARCHAR(20) NOT NULL DEFAULT '', area VARCHAR(100) NOT NULL DEFAULT '', memo TEXT,
            ip VARCHAR(45) NOT NULL DEFAULT '', sms VARCHAR(40) NOT NULL DEFAULT '', status VARCHAR(10) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL)$tail",
        "CREATE TABLE IF NOT EXISTS hits (
            id $id, k VARCHAR(120) NOT NULL, at INT NOT NULL)$tail",
    ];
    foreach ($sql as $s) db()->exec($s);
    try { db()->exec('CREATE INDEX hits_k ON hits (k)'); } catch (PDOException) { /* 이미 있음 */ }
    upgrade_schema();
}

// 예전에 만든 표에 새로 생긴 칸(주소·지도 좌표)을 더함. 이미 있으면 아무것도 안 함
function upgrade_schema(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    try { db()->query('SELECT address, lat, lng FROM listings LIMIT 1'); return; } catch (PDOException) {}
    foreach (["address VARCHAR(200) NOT NULL DEFAULT ''", 'lat DOUBLE NULL', 'lng DOUBLE NULL'] as $col) {
        try { db()->exec('ALTER TABLE listings ADD COLUMN ' . $col); } catch (PDOException) { /* 이미 있음 */ }
    }
}

// 카카오 지도 JavaScript 키(공개용 키. 카카오에 등록한 도메인에서만 동작)
function kakao_key(): string
{
    return (string)(config()['kakao_js_key'] ?? '');
}

function tables_ready(): bool
{
    try { db()->query('SELECT 1 FROM users LIMIT 1'); return true; } catch (PDOException) { return false; }
}

// ───── 출력 · 요청 도우미 ─────
function h(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function clean(mixed $v, int $max): string
{
    $s = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string)$v) ?? '');
    return mb_substr($s, 0, $max);
}

// 같은 사람이 너무 자주 보내는 것 막기: $key 로 $window 초 안에 $limit 번까지
function too_many(string $key, int $limit, int $window): bool
{
    $t = time();
    db()->prepare('DELETE FROM hits WHERE at < ?')->execute([$t - 86400]);
    $q = db()->prepare('SELECT COUNT(*) FROM hits WHERE k = ? AND at > ?');
    $q->execute([$key, $t - $window]);
    return (int)$q->fetchColumn() >= $limit;
}

function hit(string $key): void
{
    db()->prepare('INSERT INTO hits (k, at) VALUES (?, ?)')->execute([$key, time()]);
}

// ───── 관리자 로그인 ─────
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('jjadmin');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
    // 8시간 동안 아무것도 안 하면 로그아웃
    if (isset($_SESSION['uid'], $_SESSION['seen']) && time() - $_SESSION['seen'] > 8 * 3600) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['seen'] = time();
}

function current_user(): ?array
{
    start_session();
    if (empty($_SESSION['uid'])) return null;
    $q = db()->prepare('SELECT id, username, name FROM users WHERE id = ?');
    $q->execute([$_SESSION['uid']]);
    return $q->fetch() ?: null;
}

function require_login(): array
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
    if (!tables_ready()) { header('Location: setup.php'); exit; }
    upgrade_schema();
    $u = current_user();
    if (!$u) { header('Location: login.php'); exit; }
    return $u;
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function check_csrf(): void
{
    start_session();
    $t = (string)($_POST['csrf'] ?? '');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(400);
        exit('요청이 만료되었습니다. 뒤로 가서 새로고침한 뒤 다시 해 주세요.');
    }
}

function flash(?string $msg = null): ?string
{
    start_session();
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function valid_password(string $p): ?string
{
    if (mb_strlen($p) < 10) return '비밀번호는 10자 이상으로 해 주세요.';
    return null;
}

// ───── 사진 저장: 이미지인지 확인하고 다시 그려서 저장(위치정보 등 숨은 정보 제거, 최대 1800px) ─────
function save_photo(array $f): string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('사진 올리기에 실패했습니다.');
    if ($f['size'] > MAX_PHOTO_BYTES) throw new RuntimeException('사진 한 장이 15MB를 넘습니다.');
    $info = @getimagesize($f['tmp_name']);
    $make = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_WEBP => 'imagecreatefromwebp'];
    if (!$info || !isset($make[$info[2]])) throw new RuntimeException('JPG, PNG, WEBP 사진만 올릴 수 있습니다.');
    $img = @$make[$info[2]]($f['tmp_name']);
    if (!$img) throw new RuntimeException('사진을 읽을 수 없습니다.');
    // 휴대폰 사진이 옆으로 눕지 않게 방향 바로잡기
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($f['tmp_name'])['Orientation'] ?? 1);
        $deg = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($deg) $img = imagerotate($img, $deg, 0);
    }
    $w = imagesx($img); $hgt = imagesy($img); $max = 1800;
    if (max($w, $hgt) > $max) {
        $r = $max / max($w, $hgt);
        $img = imagescale($img, (int)round($w * $r), (int)round($hgt * $r), IMG_BICUBIC);
    }
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.jpg';
    $canvas = imagecreatetruecolor(imagesx($img), imagesy($img));
    imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
    imagecopy($canvas, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));
    if (!imagejpeg($canvas, UPLOAD_DIR . '/' . $name, 84)) throw new RuntimeException('사진을 저장하지 못했습니다.');
    return $name;
}

function delete_photo_file(string $name): void
{
    if (preg_match('/^[0-9]{8}-[0-9a-f]{16}\.jpg$/', $name)) @unlink(UPLOAD_DIR . '/' . $name);
}

// ───── 문자 알림(솔라피) ─────
// 키가 없으면 보내지 않고 '꺼짐'을 돌려줌. 이 컴퓨터에서는 private/data/sms.log 에 내용을 남김
function send_sms(string $text): string
{
    $c = config()['sms'] ?? [];
    $to = array_values(array_filter(array_map(fn($n) => preg_replace('/\D/', '', (string)$n), (array)($c['to'] ?? []))));
    if (empty($c['api_key']) || empty($c['api_secret']) || !$to) {
        @file_put_contents(__DIR__ . '/data/sms.log', '[' . now() . '] (보내지 않음: 문자 키 없음) ' . $text . "\n\n", FILE_APPEND);
        return '꺼짐';
    }
    $ok = 0;
    foreach ($to as $n) {
        $date = gmdate('Y-m-d\TH:i:s\Z');
        $salt = bin2hex(random_bytes(16));
        $sig = hash_hmac('sha256', $date . $salt, $c['api_secret']);
        $ch = curl_init('https://api.solapi.com/messages/v4/send');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                "Authorization: HMAC-SHA256 apiKey={$c['api_key']}, date=$date, salt=$salt, signature=$sig",
            ],
            CURLOPT_POSTFIELDS => json_encode(['message' => [
                'to' => $n, 'from' => preg_replace('/\D/', '', (string)$c['from']), 'text' => $text,
            ]], JSON_UNESCAPED_UNICODE),
        ]);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code >= 200 && $code < 300) $ok++;
        else error_log('SMS 실패 ' . $code . ' ' . substr((string)$body, 0, 300));
    }
    return $ok === count($to) ? '보냄' : ($ok ? '일부 실패' : '실패');
}

// ───── 매물 → 사이트용 데이터 ─────
function listing_public(array $l, array $photos): array
{
    $specs = [];
    foreach (preg_split('/\R/', (string)$l['specs']) as $line) {
        if (!str_contains($line, ':')) continue;
        [$k, $v] = array_map('trim', explode(':', $line, 2));
        if ($k !== '' && $v !== '') $specs[] = [$k, $v];
    }
    return [
        'id' => (int)$l['id'], 'type' => $l['type'], 'deal' => $l['deal'], 'place' => $l['place'],
        'title' => $l['title'], 'price' => $l['price'], 'info' => $l['info'],
        'specs' => $specs, 'description' => (string)$l['description'],
        'photos' => array_map(fn($p) => 'uploads/' . $p['file'], $photos),
        // 지도용 위치(소수 넷째 자리 ≈ 10m). 주소 글자는 내보내지 않음
        'lat' => isset($l['lat']) ? round((float)$l['lat'], 4) : null,
        'lng' => isset($l['lng']) ? round((float)$l['lng'], 4) : null,
    ];
}
