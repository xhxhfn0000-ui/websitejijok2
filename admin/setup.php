<?php
// 처음 한 번만: 표를 만들고 첫 관리자 계정(아버지)을 만듭니다. 계정이 하나라도 있으면 더는 열리지 않습니다.
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';

header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
migrate();
if ((int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
    header('Location: login.php');
    exit;
}

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = clean($_POST['username'] ?? '', 50);
    $name = clean($_POST['name'] ?? '', 50);
    $pw = (string)($_POST['password'] ?? '');
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) $err = '아이디는 영문·숫자 3~30자로 해 주세요.';
    elseif ($name === '') $err = '이름을 적어 주세요.';
    elseif ($e = valid_password($pw)) $err = $e;
    elseif ($pw !== ($_POST['password2'] ?? '')) $err = '비밀번호 확인이 다릅니다.';
    else {
        db()->prepare('INSERT INTO users (username, name, password_hash, created_at) VALUES (?, ?, ?, ?)')
            ->execute([$username, $name, password_hash($pw, PASSWORD_DEFAULT), now()]);
        flash('첫 관리자 계정을 만들었습니다. 로그인해 주세요.');
        header('Location: login.php');
        exit;
    }
}

admin_head('처음 설정');
?>
<h1>처음 설정</h1>
<p class="muted" style="margin-bottom:16px">관리 페이지에 들어갈 첫 계정을 만듭니다. 직원분 계정은 로그인한 뒤 '계정' 메뉴에서 추가할 수 있어요.</p>
<?php if ($err): ?><p class="err"><?= h($err) ?></p><?php endif ?>
<form method="post" class="card" style="max-width:460px">
  <?= csrf_field() ?>
  <label class="f">아이디 <small>영문·숫자</small><input type="text" name="username" autocomplete="username" required value="<?= h($_POST['username'] ?? '') ?>"></label>
  <label class="f">이름 <small>화면에 보이는 이름 (예: 조익현)</small><input type="text" name="name" required value="<?= h($_POST['name'] ?? '') ?>"></label>
  <label class="f">비밀번호 <small>10자 이상</small><input type="password" name="password" autocomplete="new-password" required></label>
  <label class="f">비밀번호 확인<input type="password" name="password2" autocomplete="new-password" required></label>
  <button class="btn">계정 만들기</button>
</form>
<?php admin_foot();
