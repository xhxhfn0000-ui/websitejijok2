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
    }
    header('Location: inquiries.php' . (isset($_GET['all']) ? '?all=1' : ''));
    exit;
}

$all = isset($_GET['all']);
$rows = db()->query('SELECT * FROM inquiries ' . ($all ? '' : "WHERE status = 'new' ") . 'ORDER BY id DESC LIMIT 300')->fetchAll();

admin_head('상담 신청', $user, 'inquiries.php');
?>
<div class="bar">
  <h1 style="margin:0">상담 신청</h1>
  <p class="muted"><a href="inquiries.php" style="<?= $all ? '' : 'font-weight:700' ?>">새로 온 것</a> · <a href="?all=1" style="<?= $all ? 'font-weight:700' : '' ?>">전체</a></p>
</div>
<?php if (!$rows): ?><div class="card empty"><?= $all ? '아직 상담 신청이 없습니다.' : '새로 온 상담 신청이 없습니다.' ?></div><?php endif ?>
<?php foreach ($rows as $r): $tel = preg_replace('/\D/', '', $r['phone']); ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
      <p><b style="font-size:18px"><?= h($r['name']) ?></b> <a href="tel:<?= h($tel) ?>" style="font-size:18px;margin-left:6px"><?= h($r['phone']) ?></a></p>
      <p class="muted"><?= h(substr($r['created_at'], 0, 16)) ?> <?php if ($r['status'] === 'new'): ?><span class="tag new">새 신청</span><?php else: ?><span class="tag">처리함</span><?php endif ?></p>
    </div>
    <?php if ($r['listing_title'] !== ''): ?>
      <p style="margin-top:6px">매물: <?php if ($r['listing_id']): ?><a href="listing.php?id=<?= (int)$r['listing_id'] ?>"><?= h($r['listing_title']) ?></a><?php else: ?><?= h($r['listing_title']) ?><?php endif ?></p>
    <?php endif ?>
    <?php if ($r['kind'] !== '' || $r['want'] !== '' || $r['area'] !== ''): ?>
      <p style="margin-top:6px"><?= h(trim($r['area'] . ' ' . $r['kind'])) ?><?= $r['want'] !== '' ? ' · ' . h($r['want']) . ' 싶음' : '' ?></p>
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
<?php admin_foot();
