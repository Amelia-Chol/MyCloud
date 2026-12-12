<?php declare(strict_types=1);
session_start();

$user = trim((string)($_POST['user'] ?? ''));
$pass = (string)($_POST['pass'] ?? '');

if ($user === '' || $pass === '') {
    header('Location: login.php?error=empty');
    exit();
}

require_once 'db.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'Nieznana'), 0, 255);

//Zapis każdej próby logowania do tabeli goscieportalu
function zapiszProbeLogowania(mysqli $conn, string $login, string $status, string $ip, string $ua): void {
    $stmt = $conn->prepare("INSERT INTO goscieportalu (username, ipaddress, datetime, status, user_agent) VALUES (?, ?, NOW(), ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $login, $ip, $status, $ua);
        $stmt->execute();
        $stmt->close();
    }
}

//Pobranie danych użytkownika z bazy na podstawie loginu
$stmtUser = $conn->prepare("SELECT id, username, password, avatar FROM users WHERE username = ?");
$stmtUser->bind_param("s", $user);
$stmtUser->execute();
$resUser = $stmtUser->get_result();
$rekord = $resUser->fetch_assoc();
$stmtUser->close();

//Weryfikacja poprawności loginu i hasła
if (!$rekord || $rekord['password'] !== $pass) {
    zapiszProbeLogowania($conn, $user, 'BLAD', $ip, $ua);
    $conn->close();

    $errCode = !$rekord ? 'no_user' : 'wrong_pass';
    header('Location: login.php?error=' . $errCode . '&user=' . urlencode($user));
    exit();
}

//Poprawne logowanie
zapiszProbeLogowania($conn, $user, 'SUKCES', $ip, $ua);

//Upewnienie się, że katalog macierzysty użytkownika istnieje na serwerze
$homeDir = __DIR__ . '/storage/' . $user;
if (!is_dir($homeDir)) {
    mkdir($homeDir, 0755, true);
}

//Ustawienie zmiennych sesyjnych użytkownika 
$_SESSION['loggedin'] = true;
$_SESSION['username'] = $user;
$_SESSION['avatar']   = !empty($rekord['avatar']) ? $rekord['avatar'] : 'avatars/default.png';
$_SESSION['home_dir'] = 'storage/' . $user;

$conn->close();
header('Location: home.php');
exit();