<?php
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';

header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
if (!tables_ready()) { header('Location: setup.php'); exit; }
if (current_user()) { header('Location: index.php'); exit; }

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = clean($_POST['username'] ?? '', 50);
    $key = 'login:' . client_ip();
    if (too_many($key, 8, 900)) {
        $err = '로그인 시도가 너무 많습니다. 15분 뒤에 다시 해 주세요.';
    } else {
        $q = db()->prepare('SELECT id, password_hash FROM users WHERE username = ?');
        $q->execute([$username]);
        $u = $q->fetch();
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash((string)$_POST['password'], PASSWORD_DEFAULT), $u['id']]);
            }
            header('Location: index.php');
            exit;
        }
        hit($key);
        $err = '아이디 또는 비밀번호가 맞지 않습니다.';
    }
}

admin_head('로그인');
?>
<h1>관리자 로그인</h1>
<?php if ($err): ?><p class="err"><?= h($err) ?></p><?php endif ?>
<form method="post" class="card" style="max-width:420px">
  <?= csrf_field() ?>
  <label class="f">아이디<input type="text" name="username" autocomplete="username" required autofocus value="<?= h($_POST['username'] ?? '') ?>"></label>
  <label class="f">비밀번호<input type="password" name="password" autocomplete="current-password" required></label>
  <button class="btn" style="width:100%">로그인</button>
</form>
<?php admin_foot();
