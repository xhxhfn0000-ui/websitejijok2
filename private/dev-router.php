<?php
// 이 컴퓨터에서 시험할 때만 쓰는 길잡이(php -S). 호스팅어에서는 .htaccess 가 같은 일을 합니다.
// 실행: php -S localhost:8080 private/dev-router.php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
if (preg_match('#(^|/)\.(?!well-known/)|^/(private|tools)(/|$)#', $path) || preg_match('#^/uploads/.*\.(php\d?|phtml|phar)$#i', $path)) {
    http_response_code(404);
    exit('Not Found');
}
if ($path === '/admin' || $path === '/admin/') {
    require __DIR__ . '/../admin/index.php';
    return true;
}
return false; // 나머지는 PHP 테스트 서버가 그대로 보여줌
