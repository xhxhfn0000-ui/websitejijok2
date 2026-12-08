<?php
// 매물 목록
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';
$user = require_login();

$status = $_GET['status'] ?? '';
$where = isset(LISTING_STATUS[$status]) ? 'WHERE l.status = ' . db()->quote($status) : '';
$rows = db()->query("SELECT l.*, (SELECT file FROM photos p WHERE p.listing_id = l.id ORDER BY sort, id LIMIT 1) AS photo,
                            (SELECT COUNT(*) FROM photos p WHERE p.listing_id = l.id) AS photo_count
                     FROM listings l $where ORDER BY l.updated_at DESC, l.id DESC")->fetchAll();
$counts = ['' => 0] + array_fill_keys(array_keys(LISTING_STATUS), 0);
foreach (db()->query('SELECT status, COUNT(*) c FROM listings GROUP BY status') as $r) { $counts[$r['status']] = (int)$r['c']; $counts[''] += (int)$r['c']; }

admin_head('매물', $user, 'index.php');
?>
<div class="bar">
  <h1 style="margin:0">매물</h1>
  <a class="btn" href="listing.php">+ 새 매물 올리기</a>
</div>
<p class="muted" style="margin-bottom:14px">
  <?php foreach (['' => '전체'] + LISTING_STATUS as $k => $label): ?>
    <a href="?status=<?= h($k) ?>" style="margin-right:12px;<?= $status === $k ? 'font-weight:700' : '' ?>"><?= $label ?> <?= $counts[$k] ?? 0 ?></a>
  <?php endforeach ?>
</p>
<?php if (!$rows): ?>
  <div class="card empty">아직 매물이 없습니다. '새 매물 올리기'를 눌러 첫 매물을 올려 보세요.</div>
<?php endif ?>
<?php foreach ($rows as $l): ?>
  <a class="card" href="listing.php?id=<?= (int)$l['id'] ?>" style="display:flex;gap:14px;align-items:center;text-decoration:none;color:inherit">
    <div style="width:96px;height:72px;flex:none;border-radius:10px;background:#e9e8e4 center/cover no-repeat<?= $l['photo'] ? ";background-image:url('../uploads/" . h($l['photo']) . "')" : '' ?>"></div>
    <div style="min-width:0;flex:1">
      <p class="muted"><?= h($l['type']) ?> · <?= h($l['deal']) ?> · <?= h($l['place']) ?></p>
      <p style="font-weight:700;font-size:17px"><?= h($l['title']) ?></p>
      <p><?= h($l['price']) ?> <span class="muted">· 사진 <?= (int)$l['photo_count'] ?>장<?= ($l['lat'] ?? null) === null ? ' · <b style="color:#b45309">지도 위치 없음</b>' : '' ?> · <?= h(substr($l['updated_at'], 0, 10)) ?> 수정</span></p>
    </div>
    <span class="tag <?= h($l['status']) ?>"><?= h(LISTING_STATUS[$l['status']] ?? $l['status']) ?></span>
  </a>
<?php endforeach ?>
<?php admin_foot();
