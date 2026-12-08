<?php
// 사이트에 보여줄 매물 목록(공개 상태만). 사이트의 listings.js 가 이 주소를 불러 씁니다.
declare(strict_types=1);
require __DIR__ . '/../private/lib.php';

header('Cache-Control: public, max-age=60');
try {
    if (!tables_ready()) json_out(['listings' => [], 'kakao_key' => kakao_key()]);
    upgrade_schema();
    $rows = db()->query("SELECT * FROM listings WHERE status = 'open' ORDER BY updated_at DESC, id DESC")->fetchAll();
    $photos = [];
    foreach (db()->query('SELECT listing_id, file FROM photos ORDER BY sort, id')->fetchAll() as $p) {
        $photos[(int)$p['listing_id']][] = $p;
    }
    json_out([
        'listings' => array_map(fn($l) => listing_public($l, $photos[(int)$l['id']] ?? []), $rows),
        'kakao_key' => kakao_key(),
    ]);
} catch (Throwable $e) {
    error_log('listings API: ' . $e->getMessage());
    json_out(['error' => '매물을 불러오지 못했습니다.'], 500);
}
