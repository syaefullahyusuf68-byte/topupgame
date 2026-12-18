<?php
$dbHost = 'ISI_MYSQL_HOST_DARI_INFINITYFREE';
$dbUser = 'ISI_MYSQL_USERNAME';
$dbPass = 'ISI_PASSWORD_DATABASE';
$dbName = 'ISI_NAMA_DATABASE';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_errno) {
    error_log('[nexora] db connect error: ' . $conn->connect_error);
    http_response_code(500);
    exit('Koneksi database gagal.');
}

$conn->set_charset('utf8mb4');