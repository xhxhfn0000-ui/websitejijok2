<?php
// 상담 신청 받기: 저장하고, 설정된 휴대폰으로 문자 알림을 보냅니다.
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'POST로만 보낼 수 있습니다.'], 405);

$in = $_POST;
if (str_contains((string)($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
}

// 사람이 아닌 프로그램이 채우는 숨은 칸(website)이 차 있으면 받은 척만 함
if (!empty($in['website'])) json_out(['ok' => true]);

$name  = clean($in['name'] ?? '', 30);
$phone = clean($in['phone'] ?? '', 20);
$digits = preg_replace('/\D/', '', $phone);
$memo  = clean($in['memo'] ?? '', 1000);
$kind  = clean($in['kind'] ?? '', 20);
$want  = clean($in['want'] ?? '', 20);
$area  = clean($in['area'] ?? '', 60);
$listingId = (int)($in['listing_id'] ?? 0) ?: null;

// 매물의뢰 폼의 '원하는 일'은 네 가지만 받음. 그 밖의 값은 비움
if (!in_array($want, ['팔고', '임대 놓고', '사고', '빌리고'], true)) $want = '';

// field: 화면에서 어느 칸이 잘못됐는지 표시하는 데 씀
if ($name === '') json_out(['error' => '이름을 적어 주세요.', 'field' => 'name'], 422);
if (!preg_match('/^0\d{8,10}$/', $digits)) json_out(['error' => '연락처를 다시 확인해 주세요. (예: 010-1234-5678)', 'field' => 'phone'], 422);
if (empty($in['agree'])) json_out(['error' => '개인정보 수집·이용에 동의해 주세요.', 'field' => 'agree'], 422);

// 신청 종류 이름(문자 머리말). 관리자 목록(admin/inquiries.php)도 같은 기준으로 나눔
function inquiry_label(?int $listingId, string $want): string
{
    if ($listingId) return '매물 문의';
    if (in_array($want, ['팔고', '임대 놓고'], true)) return '매물의뢰·내놓음';
    if (in_array($want, ['사고', '빌리고'], true)) return '매물의뢰·찾음';
    return '상담신청';
}

try {
    migrate();
    $ip = client_ip();
    if (too_many('inq:' . $ip, 5, 600)) json_out(['error' => '잠시 후 다시 신청해 주세요. 급하시면 042-822-8924로 전화 주세요.'], 429);
    hit('inq:' . $ip);

    $title = '';
    if ($listingId) {
        $q = db()->prepare('SELECT title, place, price FROM listings WHERE id = ?');
        $q->execute([$listingId]);
        if ($l = $q->fetch()) $title = $l['title']; else $listingId = null;
    }

    db()->prepare('INSERT INTO inquiries (listing_id, listing_title, name, phone, kind, want, area, memo, ip, created_at)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([$listingId, $title, $name, $phone, $kind, $want, $area, $memo, $ip, now()]);
    $id = (int)db()->lastInsertId();

    // 문자 내용: 어떤 신청인지, 누가, 어떤 매물/어떤 일로, 연락처
    $about = $title !== '' ? "매물: $title" : trim(($area !== '' ? "$area " : '') . $kind . ($want !== '' ? " $want 싶음" : ''));
    $text = '[지족 ' . inquiry_label($listingId, $want) . "]\n$name ". $phone . ($about !== '' ? "\n$about" : '') . ($memo !== '' ? "\n" . mb_substr($memo, 0, 60) : '');
    $site = rtrim((string)(config()['site_url'] ?? ''), '/');
    if ($site !== '') $text .= "\n$site/admin/inquiries.php";
    $sms = send_sms($text);
    db()->prepare('UPDATE inquiries SET sms = ? WHERE id = ?')->execute([$sms, $id]);

    json_out(['ok' => true]);
} catch (Throwable $e) {
    error_log('inquiry API: ' . $e->getMessage());
    json_out(['error' => '접수 중 문제가 생겼습니다. 042-822-8924로 전화 주세요.'], 500);
}
