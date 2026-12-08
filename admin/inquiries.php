<?php
// 들어온 상담 신청 보기 · 처리 표시 · 지우기
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $iid = (int)($_POST['iid'] ?? 0);
    $act = $_POST['act'] ?? '';
    if ($act === 'done' || $act === 'new') {
        db()->prepare('UPDATE inquiries SET status = ? WHERE id = ?')->execute([$act, $iid]);
    } elseif ($act === 'delete') {
        db()->prepare('DELETE FROM inquiries WHERE id = ?')->execute([$iid]);
        flash('상담 신청을 지웠습니다.');
    } elseif ($act === 'testsms') {
        // 시험 문자: 설정(private/config.php)의 키·발신번호·받는 번호가 맞는지 확인. 실수로 여러 번 눌러도 10분에 3번까지만
        if (too_many('smstest', 3, 600)) {
            flash('시험 문자는 10분에 3번까지만 보낼 수 있습니다. 잠시 후 다시 해 주세요.');
        } else {
            hit('smstest');
            $r = send_sms("[지족 시험 문자]\n상담 신청 알림이 이 번호로 옵니다.\n" . now());
            flash(match ($r) {
                '보냄'      => '시험 문자를 보냈습니다. 휴대폰에 왔는지 확인해 주세요.',
                '꺼짐'      => '문자 설정이 비어 있어 보내지 않았습니다. config.php의 sms 칸(키, 발신번호, 받는 번호)을 채워 주세요.',
                '일부 실패' => '일부 번호로만 보냈습니다. 받는 번호를 확인해 주세요.',
                default     => '보내지 못했습니다. 솔라피 키, 발신번호 인증, 충전 잔액을 확인해 주세요.',
            });
        }
    }
    $back = array_filter(['all' => $_GET['all'] ?? null, 'type' => $_GET['type'] ?? null]);
    header('Location: inquiries.php' . ($back ? '?' . http_build_query($back) : ''));
    exit;
}

// 신청 종류: 매물의뢰 폼의 '원하는 일'(want)로 나눔. api/inquiry.php 문자 머리말과 같은 기준
//  내놓음 = 팔고 / 임대 놓고,  찾음 = 사고 / 빌리고,  일반 상담 = 그 밖(매물 문의 · 상담 남기기 페이지)
const OFFER = ['팔고', '임대 놓고'];
const SEEK  = ['사고', '빌리고'];
$types = [
    ''      => ['전부', null],
    'req'   => ['매물의뢰 전체', array_merge(OFFER, SEEK)],
    'offer' => ['내놓는 매물', OFFER],
    'seek'  => ['찾는 매물', SEEK],
    'other' => ['일반 상담', null],
];
$type = array_key_exists($_GET['type'] ?? '', $types) ? (string)($_GET['type'] ?? '') : '';
$all = isset($_GET['all']);

// 조건 만들기. $where 에 status 조건을 더해 목록과 종류별 개수에 같이 씀
$typeSql = function (string $t): array {
    $list = match ($t) { 'req' => array_merge(OFFER, SEEK), 'offer' => OFFER, 'seek' => SEEK, 'other' => array_merge(OFFER, SEEK), default => [] };
    if (!$list) return ['', []];
    $in = implode(',', array_fill(0, count($list), '?'));
    return [($t === 'other' ? "want NOT IN ($in)" : "want IN ($in)"), $list];
};
$where = function (string $t) use ($all, $typeSql): array {
    [$cond, $args] = $typeSql($t);
    $parts = array_filter([$all ? '' : "status = 'new'", $cond]);
    return [$parts ? 'WHERE ' . implode(' AND ', $parts) . ' ' : '', $args];
};
[$w, $args] = $where($type);
$q = db()->prepare("SELECT * FROM inquiries {$w}ORDER BY id DESC LIMIT 300");
$q->execute($args);
$rows = $q->fetchAll();
$counts = [];
foreach (array_keys($types) as $t) {
    [$cw, $ca] = $where($t);
    $c = db()->prepare("SELECT COUNT(*) FROM inquiries $cw");
    $c->execute($ca);
    $counts[$t] = (int)$c->fetchColumn();
}
$link = fn(array $p) => 'inquiries.php' . (($p = array_filter($p)) ? '?' . http_build_query($p) : '');

// 카드에 붙는 종류 꼬리표와 한 줄 요약
function inquiry_kind(array $r): array
{
    if (in_array($r['want'], OFFER, true)) return ['내놓는 매물', 'background:#e7f0ff;color:#0f2f66'];
    if (in_array($r['want'], SEEK, true))  return ['찾는 매물', 'background:#e8f6ee;color:#17603a'];
    if ($r['listing_id'] || $r['listing_title'] !== '') return ['매물 문의', 'background:#fbf3e2;color:#8a6417'];
    return ['일반 상담', 'background:#f1f1ef;color:#4b5563'];
}

// 문자 알림 설정 상태(비밀값은 보이지 않고, 받는 번호는 가운데를 가림)
$sms = config()['sms'] ?? [];
$smsTo = array_values(array_filter(array_map(fn($n) => preg_replace('/\D/', '', (string)$n), (array)($sms['to'] ?? []))));
$smsOn = !empty($sms['api_key']) && !empty($sms['api_secret']) && $smsTo;
$smsToText = implode(', ', array_map(fn($n) => substr($n, 0, 3) . '-****-' . substr($n, -4), $smsTo));

admin_head('상담 신청', $user, 'inquiries.php');
?>
<div class="bar">
  <h1 style="margin:0">상담 신청</h1>
  <p class="muted"><a href="<?= h($link(['type' => $type])) ?>" style="<?= $all ? '' : 'font-weight:700' ?>">새로 온 것</a> · <a href="<?= h($link(['all' => 1, 'type' => $type])) ?>" style="<?= $all ? 'font-weight:700' : '' ?>">처리한 것까지</a></p>
</div>
<p style="display:flex;gap:6px;flex-wrap:wrap;margin:0 0 14px">
  <?php foreach ($types as $t => [$label]): ?>
    <a class="btn small <?= $t === $type ? '' : 'line' ?>" href="<?= h($link(['all' => $all ? 1 : null, 'type' => $t])) ?>"><?= h($label) ?> <?= $counts[$t] ?></a>
  <?php endforeach ?>
</p>
<?php if (!$rows): ?><div class="card empty"><?= $all ? '해당하는 상담 신청이 없습니다.' : '새로 온 상담 신청이 없습니다.' ?></div><?php endif ?>
<?php foreach ($rows as $r): $tel = preg_replace('/\D/', '', $r['phone']); [$kindLabel, $kindStyle] = inquiry_kind($r); ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
      <p><span class="tag" style="<?= $kindStyle ?>;font-size:13px;margin-right:6px"><?= $kindLabel ?></span><b style="font-size:18px"><?= h($r['name']) ?></b> <a href="tel:<?= h($tel) ?>" style="font-size:18px;margin-left:6px"><?= h($r['phone']) ?></a></p>
      <p class="muted"><?= h(substr($r['created_at'], 0, 16)) ?> <?php if ($r['status'] === 'new'): ?><span class="tag new">새 신청</span><?php else: ?><span class="tag">처리함</span><?php endif ?></p>
    </div>
    <?php if ($r['listing_title'] !== ''): ?>
      <p style="margin-top:6px">매물: <?php if ($r['listing_id']): ?><a href="listing.php?id=<?= (int)$r['listing_id'] ?>"><?= h($r['listing_title']) ?></a><?php else: ?><?= h($r['listing_title']) ?><?php endif ?></p>
    <?php endif ?>
    <?php if ($r['kind'] !== '' || $r['want'] !== '' || $r['area'] !== ''): ?>
      <p style="margin-top:6px;font-size:16px"><?= h(trim(($r['area'] !== '' ? $r['area'] . '의 ' : '') . $r['kind'])) ?><?= $r['want'] !== '' ? ' <b>' . h($r['want']) . ' 싶음</b>' : '' ?></p>
    <?php endif ?>
    <?php if (trim((string)$r['memo']) !== ''): ?><p style="margin-top:6px;white-space:pre-wrap;background:#fafaf8;border-radius:8px;padding:10px"><?= h($r['memo']) ?></p><?php endif ?>
    <p class="muted" style="margin-top:6px">문자 알림: <?= h($r['sms'] ?: '-') ?></p>
    <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
      <a class="btn small" href="tel:<?= h($tel) ?>">전화 걸기</a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="iid" value="<?= (int)$r['id'] ?>"><input type="hidden" name="act" value="<?= $r['status'] === 'new' ? 'done' : 'new' ?>"><button class="btn line small"><?= $r['status'] === 'new' ? '처리함으로 표시' : '새 신청으로 되돌리기' ?></button></form>
      <form method="post" onsubmit="return confirm('이 상담 신청을 지울까요? 되돌릴 수 없습니다.')"><?= csrf_field() ?><input type="hidden" name="iid" value="<?= (int)$r['id'] ?>"><input type="hidden" name="act" value="delete"><button class="btn red small">지우기</button></form>
    </div>
  </div>
<?php endforeach ?>
<div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:24px">
  <p>문자 알림(솔라피):
    <?php if ($smsOn): ?><span class="tag" style="background:#e8f6ee;color:#17603a">켜짐</span> <span class="muted">받는 번호 <?= h($smsToText) ?></span>
    <?php else: ?><span class="tag hidden">꺼짐</span> <span class="muted">config.php의 sms 칸을 채우면 켜집니다.</span><?php endif ?>
  </p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="testsms"><button class="btn line small">시험 문자 보내기</button></form>
</div>
<?php admin_foot();
