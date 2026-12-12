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
$ipaddress = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'Nieznana'), 0, 255);
$screen_res = substr((string)($_POST['ekran'] ?? ''), 0, 30);
$window_res = substr((string)($_POST['okno'] ?? ''), 0, 30);
$color_depth = (int)($_POST['kolory'] ?? 0);
$cookies_enabled = ($_POST['cookies'] ?? 'NIE') === 'TAK' ? 1 : 0;
$java_enabled = ($_POST['java'] ?? 'NIE') === 'TAK' ? 1 : 0;
$browser_lang = substr((string)($_POST['jezyk'] ?? ''), 0, 20);

$stmt = $conn->prepare("INSERT INTO goscieportalu 
    (ipaddress, datetime, user_agent, screen_res, window_res, color_depth, cookies_enabled, java_enabled, browser_lang) 
    VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?)");

if ($stmt) {
    $stmt->bind_param(
        "ssssiiis",
        $ipaddress,
        $user_agent,
        $screen_res,
        $window_res,
        $color_depth,
        $cookies_enabled,
        $java_enabled,
        $browser_lang
    );
    if ($stmt->execute()) {
        $_SESSION['ostatni_zapis_goscia'] = time();
        echo "OK";
    }
    $stmt->close();
}

$conn->close();