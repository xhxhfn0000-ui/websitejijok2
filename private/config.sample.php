<?php
// 설정 예시입니다. 이 파일을 같은 폴더에 config.php 로 복사한 뒤 값을 채우세요.
// config.php 는 비밀번호와 문자 키가 들어가므로 GitHub에 올라가지 않습니다(.gitignore).
// 호스팅어에서는 hPanel 파일 관리자로 public_html/private/config.php 를 직접 만들어 넣으세요.

return [
    // 데이터베이스 ─ 호스팅어 hPanel > 데이터베이스 > MySQL 에서 만든 값
    'db' => [
        'dsn'  => 'mysql:host=localhost;dbname=여기에_DB이름;charset=utf8mb4',
        'user' => '여기에_DB사용자',
        'pass' => '여기에_DB비밀번호',
    ],
    // 이 컴퓨터에서 시험할 때는 위 대신 아래처럼 SQLite 파일을 씁니다.
    // 'db' => ['dsn' => 'sqlite:' . __DIR__ . '/data/local.sqlite', 'user' => null, 'pass' => null],

    // 상담 신청 문자 알림 ─ 솔라피(solapi.com) 콘솔 > API Key 관리
    // api_key 를 비워 두면 문자는 보내지 않고 상담 신청만 저장합니다.
    'sms' => [
        'api_key'    => '',
        'api_secret' => '',
        'from'       => '0428228924',          // 솔라피에 등록·인증한 발신번호(숫자만)
        'to'         => ['01000000000'],        // 알림 받을 휴대폰(여러 명이면 쉼표로 추가)
    ],

    // 카카오 지도 ─ developers.kakao.com > 내 애플리케이션 > 앱 키 > JavaScript 키
    // (플랫폼 > Web 에 사이트 도메인을 등록해야 동작). 비워 두면 지도는 안 나옵니다.
    'kakao_js_key' => '',

    // 사이트 주소(문자 안의 관리 페이지 링크에 씀). 예: https://jijok.co.kr
    'site_url' => '',
];
