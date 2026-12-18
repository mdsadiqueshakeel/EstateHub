<?php
// Local PHP development server only.
$path = rawurldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) ?: '/' );
if ( preg_match( '~(?:^|/)(?:\.|wp-config|setup(?:-[a-z-]+)?\.php|router\.php)|\.(md|ps1|log|sql)$~i', $path ) || str_contains( $path, '\\' ) ) {
    http_response_code( 403 );
    exit;
}
if ( is_file( __DIR__ . $path ) || is_dir( __DIR__ . $path ) ) {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
