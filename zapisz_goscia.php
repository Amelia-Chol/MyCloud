<?php declare(strict_types=1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit();
}

if (isset($_SESSION['ostatni_zapis_goscia']) && (time() - $_SESSION['ostatni_zapis_goscia']) < 20) {
    echo "ALREADY_LOGGED";
    exit();
}

require_once 'db.php';

$ipaddress  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'Nieznana'), 0, 255);
$status     = 'WIZYTA';

$stmt = $conn->prepare("INSERT INTO goscieportalu (ipaddress, datetime, status, user_agent) VALUES (?, NOW(), ?, ?)");

if ($stmt) {
    $stmt->bind_param("sss", $ipaddress, $status, $user_agent);
    if ($stmt->execute()) {
        $_SESSION['ostatni_zapis_goscia'] = time();
        echo "OK";
    }
    $stmt->close();
}

$conn->close();