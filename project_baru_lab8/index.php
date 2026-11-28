<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$routes = [
    'barang/list'   => __DIR__ . '/modules/barang/list.php',
    'barang/tambah' => __DIR__ . '/modules/barang/tambah.php',
    'barang/ubah'   => __DIR__ . '/modules/barang/ubah.php',
    'barang/hapus'  => __DIR__ . '/modules/barang/hapus.php',
];

$page = $_GET['page'] ?? 'barang/list';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

require_once __DIR__ . '/views/header.php';

require $contentFile;

require_once __DIR__ . '/views/footer.php';

?>
