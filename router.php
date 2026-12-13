<?php
// Local testing only: php -S 127.0.0.1:8080 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(data|lib)(/|$)|/\.|^/uploads/.*\.ph#i', $path)) {
    http_response_code(403);
    exit('Forbidden');
}
// Same clean addresses as .htaccess.
if (preg_match('#^/([a-z-]+)$#', $path, $m) && is_file(__DIR__ . "/{$m[1]}.php")) {
    $_SERVER['SCRIPT_NAME'] = "/{$m[1]}.php";
    require __DIR__ . "/{$m[1]}.php";
    return true;
}
return false;
