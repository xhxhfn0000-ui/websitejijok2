<?php
// 매물 올리기 · 고치기 · 사진 관리 · 지우기
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';
require __DIR__ . '/../private/admin_layout.php';
$user = require_login();

const MAX_PHOTOS = 30;
// 지도 좌표: 숫자이고 우리나라 범위 안일 때만 받음
function coord(mixed $v, float $min, float $max): ?float
{
    if (!is_numeric($v)) return null;
    $f = (float)$v;
    return $f >= $min && $f <= $max ? $f : null;
}
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$l = null;
if ($id) {
    $q = db()->prepare('SELECT * FROM listings WHERE id = ?');
    $q->execute([$id]);
    $l = $q->fetch() ?: null;
    if (!$l) { flash('없는 매물입니다.'); header('Location: index.php'); exit; }
}
$photos = function () use (&$id): array {
    $q = db()->prepare('SELECT * FROM photos WHERE listing_id = ? ORDER BY sort, id');
    $q->execute([$id]);
    return $q->fetchAll();
};

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['act'] ?? 'save';

    if ($act === 'delete' && $l) {
        foreach ($photos() as $p) delete_photo_file($p['file']);
        db()->prepare('DELETE FROM photos WHERE listing_id = ?')->execute([$id]);
        db()->prepare('DELETE FROM listings WHERE id = ?')->execute([$id]);
        flash("'{$l['title']}' 매물을 지웠습니다.");
        header('Location: index.php');
        exit;
    }

    if (in_array($act, ['photo_delete', 'photo_cover'], true) && $l) {
        $pid = (int)($_POST['photo'] ?? 0);
        $q = db()->prepare('SELECT * FROM photos WHERE id = ? AND listing_id = ?');
        $q->execute([$pid, $id]);
        if ($p = $q->fetch()) {
            if ($act === 'photo_delete') {
                delete_photo_file($p['file']);
                db()->prepare('DELETE FROM photos WHERE id = ?')->execute([$pid]);
                flash('사진을 지웠습니다.');
            } else {
                $min = (int)db()->query('SELECT COALESCE(MIN(sort), 0) FROM photos WHERE listing_id = ' . $id)->fetchColumn();
                db()->prepare('UPDATE photos SET sort = ? WHERE id = ?')->execute([$min - 1, $pid]);
                flash('대표 사진을 바꿨습니다.');
            }
            db()->prepare('UPDATE listings SET updated_at = ? WHERE id = ?')->execute([now(), $id]);
        }
        header('Location: listing.php?id=' . $id . '#photos');
        exit;
    }

    // 저장
    $d = [
        'type' => in_array($_POST['type'] ?? '', LISTING_TYPES, true) ? $_POST['type'] : '',
        'deal' => in_array($_POST['deal'] ?? '', LISTING_DEALS, true) ? $_POST['deal'] : '',
        'place' => clean($_POST['place'] ?? '', 100),
        'title' => clean($_POST['title'] ?? '', 150),
        'price' => clean($_POST['price'] ?? '', 100),
        'info' => clean($_POST['info'] ?? '', 200),
        'specs' => clean(str_replace("\r", '', (string)($_POST['specs'] ?? '')), 3000),
        'description' => clean(str_replace("\r", '', (string)($_POST['description'] ?? '')), 5000),
        'status' => isset(LISTING_STATUS[$_POST['status'] ?? '']) ? $_POST['status'] : 'open',
        'address' => clean($_POST['address'] ?? '', 200),
        'lat' => coord($_POST['lat'] ?? '', 33, 39),
        'lng' => coord($_POST['lng'] ?? '', 124, 132),
    ];
    if ($d['lat'] === null || $d['lng'] === null) $d['lat'] = $d['lng'] = null;
    if ($d['type'] === '') $errors[] = '매물 종류를 골라 주세요.';
    if ($d['deal'] === '') $errors[] = '거래 유형을 골라 주세요.';
    if ($d['title'] === '') $errors[] = '매물 이름을 적어 주세요.';

    if (!$errors) {
        if ($l) {
            db()->prepare('UPDATE listings SET type=?, deal=?, place=?, title=?, price=?, info=?, specs=?, description=?, status=?, address=?, lat=?, lng=?, updated_at=? WHERE id=?')
                ->execute([...array_values($d), now(), $id]);
        } else {
            db()->prepare('INSERT INTO listings (type, deal, place, title, price, info, specs, description, status, address, lat, lng, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([...array_values($d), now(), now()]);
            $id = (int)db()->lastInsertId();
        }
        // 새 사진
        $up = $_FILES['photos'] ?? null;
        $msgs = [];
        if ($up && is_array($up['name'])) {
            $have = count($photos());
            $sort = (int)db()->query('SELECT COALESCE(MAX(sort), 0) FROM photos WHERE listing_id = ' . $id)->fetchColumn();
            foreach ($up['name'] as $i => $n) {
                if ($up['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                if ($have >= MAX_PHOTOS) { $msgs[] = '사진은 매물 하나에 ' . MAX_PHOTOS . '장까지입니다.'; break; }
                try {
                    $file = save_photo(['name' => $n, 'tmp_name' => $up['tmp_name'][$i], 'error' => $up['error'][$i], 'size' => $up['size'][$i]]);
                    db()->prepare('INSERT INTO photos (listing_id, file, sort) VALUES (?, ?, ?)')->execute([$id, $file, ++$sort]);
                    $have++;
                } catch (RuntimeException $e) {
                    $msgs[] = $n . ': ' . $e->getMessage();
                }
            }
        }
        flash('저장했습니다.' . ($msgs ? ' (' . implode(' / ', $msgs) . ')' : ''));
        header('Location: listing.php?id=' . $id);
        exit;
    }
    $l = array_merge($l ?? [], $d);
}

$v = fn(string $k) => h((string)($l[$k] ?? ''));
$pics = $id ? $photos() : [];
admin_head($l && $id ? '매물 고치기' : '새 매물', $user, 'index.php');
?>
<p style="margin-bottom:10px"><a href="index.php">← 매물 목록</a></p>
<h1><?= $id ? '매물 고치기' : '새 매물 올리기' ?></h1>
<?php foreach ($errors as $e): ?><p class="err"><?= h($e) ?></p><?php endforeach ?>

<form method="post" enctype="multipart/form-data" class="card">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?: '' ?>">
  <div class="grid">
    <label class="f">매물 종류
      <select name="type" required><option value="">고르세요</option>
        <?php foreach (LISTING_TYPES as $t): ?><option <?= ($l['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?>
      </select></label>
    <label class="f">거래 유형 <small>상가·빌딩의 월세는 사이트에 '임대'로 보입니다</small>
      <select name="deal" required><option value="">고르세요</option>
        <?php foreach (LISTING_DEALS as $t): ?><option <?= ($l['deal'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?>
      </select></label>
  </div>
  <label class="f">매물 이름 <small>예: 지족역 대로변 1층 상가</small><input type="text" name="title" required value="<?= $v('title') ?>"></label>
  <div class="grid">
    <label class="f">동네 · 단지명 <small>검색에 쓰여요. 예: 지족동 열매마을</small><input type="text" name="place" value="<?= $v('place') ?>"></label>
    <label class="f">가격 <small>예: 보증금 3,000 / 월 200, 매매 12억</small><input type="text" name="price" value="<?= $v('price') ?>"></label>
  </div>
  <div class="f" id="where">
    <label for="address">주소 <small>지도에 위치를 찍는 데만 써요. 사이트에는 주소가 안 나오고 지도에는 면적·가격 말풍선으로 위치가 보여요.</small></label>
    <div style="display:flex;gap:8px;margin-top:6px">
      <input type="text" id="address" name="address" value="<?= $v('address') ?>" placeholder="예: 대전 유성구 지족동 123-4 또는 지족로 300" style="flex:1;margin:0">
      <button type="button" class="btn line" id="findAddr" style="white-space:nowrap">위치 찾기</button>
    </div>
    <input type="hidden" name="lat" value="<?= $v('lat') ?>"><input type="hidden" name="lng" value="<?= $v('lng') ?>">
    <p class="muted" id="mapMsg" style="margin-top:8px;font-size:13px"></p>
    <div id="pickMap" style="display:none;height:260px;border-radius:10px;margin-top:8px;overflow:hidden"></div>
  </div>
  <label class="f">한 줄 정보 <small>목록에 보여요. 예: 전용 84㎡ · 12층 · 남향</small><input type="text" name="info" value="<?= $v('info') ?>"></label>
  <label class="f">상세 정보 <small>한 줄에 하나씩 '항목: 내용'으로 적어 주세요. 상세 페이지 표에 나와요.</small>
    <textarea name="specs" placeholder="전용면적: 84㎡&#10;해당층 / 총층: 12층 / 20층&#10;방향: 남향&#10;입주 가능일: 협의&#10;주차: 1대"><?= $v('specs') ?></textarea></label>
  <label class="f">설명 <small>위치 장점, 주변 상권, 협의 가능한 조건 등</small><textarea name="description" style="min-height:150px"><?= $v('description') ?></textarea></label>
  <label class="f">사진 추가 <small>여러 장을 한 번에 고를 수 있어요. 휴대폰에서는 바로 촬영도 돼요. (JPG·PNG·WEBP, 한 장 15MB까지)</small>
    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple style="margin-top:8px"></label>
  <label class="f">공개 상태
    <select name="status"><?php foreach (LISTING_STATUS as $k => $label): ?><option value="<?= $k ?>" <?= ($l['status'] ?? 'open') === $k ? 'selected' : '' ?>><?= $label ?><?= $k === 'open' ? ' (사이트에 보임)' : ' (사이트에 안 보임)' ?></option><?php endforeach ?></select></label>
  <button class="btn" style="width:100%;padding:14px">저장하기</button>
</form>

<script>
(() => {
  const KEY = <?= json_encode(kakao_key()) ?>;
  const form = document.querySelector('#where').closest('form');
  const addr = document.querySelector('#address'), btn = document.querySelector('#findAddr');
  const msg = document.querySelector('#mapMsg'), box = document.querySelector('#pickMap');
  const say = t => msg.textContent = t;
  const has = () => form.lat.value !== '' && form.lng.value !== '';
  addr.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); btn.click(); } });
  if (!KEY) {
    btn.disabled = true;
    say(has() ? '지도 위치가 저장돼 있어요. (지도 키를 넣으면 여기서 확인할 수 있어요)' : '카카오 지도 키를 넣으면 주소로 위치를 찾아 지도에 표시돼요. 지금은 주소만 저장돼요.');
    return;
  }
  let map, mark;
  const put = (lat, lng) => {
    const p = new kakao.maps.LatLng(lat, lng);
    form.lat.value = lat.toFixed(6); form.lng.value = lng.toFixed(6);
    box.style.display = 'block'; map.relayout();
    mark.setPosition(p); mark.setMap(map); map.setCenter(p);
    say('이 위치로 저장돼요. 핀이 조금 틀리면 끌어서 옮기세요.');
  };
  const s = document.createElement('script');
  s.src = 'https://dapi.kakao.com/v2/maps/sdk.js?autoload=false&libraries=services&appkey=' + encodeURIComponent(KEY);
  s.onerror = () => say('지도를 불러오지 못했어요. 카카오에 이 사이트 주소(도메인)가 등록됐는지 확인해 주세요.');
  s.onload = () => kakao.maps.load(() => {
    box.style.display = 'block';
    map = new kakao.maps.Map(box, { center: new kakao.maps.LatLng(36.38, 127.3185), level: 4 });
    mark = new kakao.maps.Marker({ draggable: true });
    kakao.maps.event.addListener(mark, 'dragend', () => { const p = mark.getPosition(); put(p.getLat(), p.getLng()); });
    kakao.maps.event.addListener(map, 'click', e => put(e.latLng.getLat(), e.latLng.getLng()));
    if (has()) put(+form.lat.value, +form.lng.value); else say('주소를 적고 "위치 찾기"를 눌러 주세요.');
    const geo = new kakao.maps.services.Geocoder(), places = new kakao.maps.services.Places();
    const OK = kakao.maps.services.Status.OK;
    btn.onclick = () => {
      const q = addr.value.trim();
      if (!q) { say('주소를 먼저 적어 주세요.'); addr.focus(); return; }
      say('찾는 중…');
      geo.addressSearch(q, (r, st) => {
        if (st === OK) return put(+r[0].y, +r[0].x);
        places.keywordSearch(q, (r2, st2) => st2 === OK ? put(+r2[0].y, +r2[0].x)
          : say('주소를 찾지 못했어요. 동·번지나 도로명을 확인하거나, 지도를 눌러 직접 찍어 주세요.'));
      });
    };
    addr.addEventListener('input', () => { if (has()) say('주소를 바꿨으면 "위치 찾기"를 다시 눌러 주세요.'); });
  });
  document.head.appendChild(s);
})();
</script>

<?php if ($id): ?>
  <h2 id="photos" style="font-size:18px;margin:26px 0 10px">사진 <?= count($pics) ?>장 <span class="muted">· 맨 앞 사진이 대표 사진이에요</span></h2>
  <?php if (!$pics): ?><div class="card empty">아직 사진이 없습니다. 위 '사진 추가'로 올려 주세요.</div><?php endif ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px">
    <?php foreach ($pics as $i => $p): ?>
      <div class="card" style="padding:8px;margin:0">
        <img src="../uploads/<?= h($p['file']) ?>" alt="" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:8px;display:block">
        <div style="display:flex;gap:6px;margin-top:8px;flex-wrap:wrap">
          <?php if ($i === 0): ?><span class="tag">대표</span><?php else: ?>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="act" value="photo_cover"><input type="hidden" name="photo" value="<?= (int)$p['id'] ?>"><button class="btn line small">대표로</button></form>
          <?php endif ?>
          <form method="post" onsubmit="return confirm('이 사진을 지울까요?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="act" value="photo_delete"><input type="hidden" name="photo" value="<?= (int)$p['id'] ?>"><button class="btn red small">지우기</button></form>
        </div>
      </div>
    <?php endforeach ?>
  </div>

  <form method="post" style="margin-top:36px" onsubmit="return confirm('이 매물과 사진을 모두 지울까요? 되돌릴 수 없습니다. 사이트에서만 내리려면 공개 상태를 \'숨김\'이나 \'거래완료\'로 바꾸세요.')">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="act" value="delete">
    <button class="btn red">이 매물 지우기</button>
  </form>
<?php endif ?>
<?php admin_foot();
