
<?php

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

// Menentukan modul dan halaman
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar route yang diizinkan
$routes = [
    "barang/list" => __DIR__ . "/module/barang/list.php",
    "barang/add" => __DIR__ . "/module/barang/add.php",
    "barang/edit" => __DIR__ . "/module/barang/edit.php",
    "barang/delete" => __DIR__ . "/module/barang/delete.php",
    "barang/cek_koneksi" => __DIR__ . "/module/barang/cek_koneksi.php",
];

$routeKey = $module . "/" . $page;

// Memanggil template header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$routeKey])) {

    require $routes[$routeKey];

} else {

    http_response_code(404);

    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>
