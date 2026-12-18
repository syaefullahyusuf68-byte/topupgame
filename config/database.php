<?php
/*
 * KONFIGURASI DATABASE HOSTING INFINITYFREE
 * Isi empat nilai di bawah dari Control Panel > MySQL Databases.
 * Jangan gunakan localhost atau user root pada hosting.
 */
$host = 'ISI_MYSQL_HOST_DARI_INFINITYFREE'; // contoh format: sqlXXX.infinityfree.com
$user = 'ISI_MYSQL_USERNAME';              // contoh format: if0_XXXXXXXX
$password = 'ISI_PASSWORD_DATABASE';       // password database/hosting account
$database = 'ISI_NAMA_DATABASE';           // contoh format: if0_XXXXXXXX_nexora

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $password, $database);
if ($conn->connect_errno) {
    error_log('NEXORA database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi config/database.php.');
}
$conn->set_charset('utf8mb4');
