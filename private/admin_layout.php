<?php
// 관리 페이지 공통 머리 · 꼬리 (휴대폰에서도 쓰기 편하게)
declare(strict_types=1);

function admin_head(string $title, ?array $user = null, string $active = ''): void
{
    $newCount = 0;
    if ($user) {
        try { $newCount = (int)db()->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn(); } catch (PDOException) {}
    }
    $nav = ['index.php' => '매물', 'inquiries.php' => '상담 신청', 'users.php' => '계정'];
    ?><!DOCTYPE html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= h($title) ?> · 지족 관리</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:"Pretendard","Apple SD Gothic Neo","Noto Sans KR","Malgun Gothic",sans-serif; color:#0f1b2d; background:#f6f5f2; font-size:16px; line-height:1.5; }
  a { color:#0f2f66; }
  header { background:#0f2f66; color:#fff; }
  .top { max-width:980px; margin:0 auto; padding:14px 18px; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
  .top b { font-size:17px; } .top b span { color:#f1dcae; font-weight:500; margin-left:6px; font-size:14px; }
  .top nav { display:flex; gap:4px; flex-wrap:wrap; }
  .top nav a { color:#fff; text-decoration:none; padding:8px 12px; border-radius:8px; font-size:15px; }
  .top nav a.on, .top nav a:hover { background:rgba(255,255,255,.15); }
  .top nav i { font-style:normal; background:#f1dcae; color:#0f2f66; border-radius:99px; padding:0 7px; margin-left:4px; font-size:12px; font-weight:700; }
  .top form button { background:none; border:1px solid rgba(255,255,255,.4); color:#fff; border-radius:8px; padding:6px 10px; font:inherit; font-size:13px; cursor:pointer; }
  main { max-width:980px; margin:0 auto; padding:24px 18px 60px; }
  h1 { font-size:22px; margin-bottom:16px; }
  .bar { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
  .btn { display:inline-block; border:0; border-radius:10px; padding:11px 18px; background:#0f2f66; color:#fff; font:inherit; font-weight:600; text-decoration:none; cursor:pointer; }
  .btn.line { background:#fff; color:#0f2f66; border:1px solid #c9ced8; }
  .btn.red { background:#fff; color:#b42318; border:1px solid #f1b8b2; }
  .btn.small { padding:6px 12px; font-size:14px; }
  .card { background:#fff; border:1px solid #e2e2de; border-radius:14px; padding:18px; margin-bottom:12px; }
  .flash { background:#e8f3ec; border:1px solid #b5dcc3; color:#14532d; padding:12px 14px; border-radius:10px; margin-bottom:16px; }
  .err { background:#fdecea; border:1px solid #f5c2bd; color:#8a1c12; padding:12px 14px; border-radius:10px; margin-bottom:16px; }
  label.f { display:block; margin-bottom:14px; font-weight:600; font-size:15px; }
  label.f small { display:block; font-weight:400; color:#6b7280; font-size:13px; }
  input[type=text], input[type=password], input[type=search], select, textarea { display:block; width:100%; margin-top:6px; font:inherit; padding:11px 12px; border:1px solid #c9ced8; border-radius:10px; background:#fff; color:#0f1b2d; }
  textarea { min-height:110px; resize:vertical; }
  .grid { display:grid; grid-template-columns:1fr 1fr; gap:0 14px; }
  @media (max-width:600px){ .grid { grid-template-columns:1fr; } }
  table { width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e2de; border-radius:14px; overflow:hidden; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:15px; vertical-align:top; }
  th { background:#fafaf8; font-size:13px; color:#6b7280; font-weight:600; }
  .tag { display:inline-block; font-size:12px; font-weight:700; padding:2px 8px; border-radius:99px; background:#eef1f6; color:#0f2f66; }
  .tag.hidden { background:#f1f1ef; color:#6b7280; } .tag.done { background:#fbf3e2; color:#8a6417; } .tag.new { background:#fdecea; color:#b42318; }
  .muted { color:#6b7280; font-size:14px; }
  .empty { text-align:center; padding:40px 10px; color:#6b7280; }
</style></head><body>
<header><div class="top">
  <b>지족공인중개사<span>관리</span></b>
  <?php if ($user): ?>
  <nav>
    <?php foreach ($nav as $href => $label): ?>
      <a href="<?= $href ?>" class="<?= $active === $href ? 'on' : '' ?>"><?= $label ?><?php if ($href === 'inquiries.php' && $newCount): ?><i><?= $newCount ?></i><?php endif ?></a>
    <?php endforeach ?>
    <a href="../index.html" target="_blank">사이트 보기</a>
  </nav>
  <form method="post" action="logout.php"><?= csrf_field() ?><button><?= h($user['name']) ?> · 로그아웃</button></form>
  <?php endif ?>
</div></header>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= h($m) ?></p><?php endif;
}

function admin_foot(): void
{
    echo "</main>\n</body></html>";
}
