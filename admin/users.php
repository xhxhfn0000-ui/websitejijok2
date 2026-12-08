<?php
// 관리자 계정: 직원 계정 추가, 내 비밀번호 바꾸기, 다른 계정 지우기
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';
$user = require_login();

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'add') {
        $username = clean($_POST['username'] ?? '', 50);
        $name = clean($_POST['name'] ?? '', 50);
        $pw = (string)($_POST['password'] ?? '');
        $exists = db()->prepare('SELECT 1 FROM users WHERE username = ?');
        $exists->execute([$username]);
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) $err = '아이디는 영문·숫자 3~30자로 해 주세요.';
        elseif ($exists->fetch()) $err = '이미 있는 아이디입니다.';
        elseif ($name === '') $err = '이름을 적어 주세요.';
        elseif ($e = valid_password($pw)) $err = $e;
        else {
            db()->prepare('INSERT INTO users (username, name, password_hash, created_at) VALUES (?, ?, ?, ?)')
                ->execute([$username, $name, password_hash($pw, PASSWORD_DEFAULT), now()]);
            flash("$name 님 계정을 만들었습니다. 아이디와 비밀번호를 직접 전해 주세요.");
            header('Location: users.php'); exit;
        }
    } elseif ($act === 'password') {
        $q = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
        $q->execute([$user['id']]);
        $new = (string)($_POST['new'] ?? '');
        if (!password_verify((string)($_POST['current'] ?? ''), (string)$q->fetchColumn())) $err = '지금 비밀번호가 맞지 않습니다.';
        elseif ($e = valid_password($new)) $err = $e;
        elseif ($new !== ($_POST['new2'] ?? '')) $err = '새 비밀번호 확인이 다릅니다.';
        else {
            db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
            flash('비밀번호를 바꿨습니다.');
            header('Location: users.php'); exit;
        }
    } elseif ($act === 'delete') {
        $uid = (int)($_POST['uid'] ?? 0);
        if ($uid === (int)$user['id']) $err = '지금 로그인한 계정은 지울 수 없습니다.';
        else {
            db()->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
            flash('계정을 지웠습니다.');
            header('Location: users.php'); exit;
        }
    }
}

$users = db()->query('SELECT id, username, name, created_at FROM users ORDER BY id')->fetchAll();
admin_head('계정', $user, 'users.php');
?>
<h1>계정</h1>
<?php if ($err): ?><p class="err"><?= h($err) ?></p><?php endif ?>
<table style="margin-bottom:24px">
  <tr><th>이름</th><th>아이디</th><th>만든 날</th><th></th></tr>
  <?php foreach ($users as $u): ?>
  <tr>
    <td><?= h($u['name']) ?><?= (int)$u['id'] === (int)$user['id'] ? ' <span class="tag">나</span>' : '' ?></td>
    <td><?= h($u['username']) ?></td>
    <td class="muted"><?= h(substr($u['created_at'], 0, 10)) ?></td>
    <td><?php if ((int)$u['id'] !== (int)$user['id']): ?>
      <form method="post" onsubmit="return confirm('<?= h($u['name']) ?> 님 계정을 지울까요?')"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="uid" value="<?= (int)$u['id'] ?>"><button class="btn red small">지우기</button></form>
    <?php endif ?></td>
  </tr>
  <?php endforeach ?>
</table>

<div class="grid" style="gap:14px">
  <form method="post" class="card">
    <h2 style="font-size:17px;margin-bottom:12px">직원 계정 추가</h2>
    <?= csrf_field() ?><input type="hidden" name="act" value="add">
    <label class="f">아이디 <small>영문·숫자</small><input type="text" name="username" autocomplete="off" required></label>
    <label class="f">이름<input type="text" name="name" required></label>
    <label class="f">비밀번호 <small>10자 이상</small><input type="password" name="password" autocomplete="new-password" required></label>
    <button class="btn">추가하기</button>
  </form>
  <form method="post" class="card">
    <h2 style="font-size:17px;margin-bottom:12px">내 비밀번호 바꾸기</h2>
    <?= csrf_field() ?><input type="hidden" name="act" value="password">
    <label class="f">지금 비밀번호<input type="password" name="current" autocomplete="current-password" required></label>
    <label class="f">새 비밀번호 <small>10자 이상</small><input type="password" name="new" autocomplete="new-password" required></label>
    <label class="f">새 비밀번호 확인<input type="password" name="new2" autocomplete="new-password" required></label>
    <button class="btn">바꾸기</button>
  </form>
</div>
<?php admin_foot();
