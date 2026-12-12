<?php declare(strict_types=1);
session_start();

//Sprawdzenie, czy użytkownik jest zalogowany
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

//Ścieżka do katalogu macierzystego zalogowanego użytkownika
$username   = (string)$_SESSION['username'];
$baseRelDir = $_SESSION['home_dir'] ?? ('storage/' . $username);
$baseAbsDir = __DIR__ . '/' . $baseRelDir;

//Pobranie nazwy pliku i ewentualnego podkatalogu z paska adresu 
$fileName = basename((string)($_GET['file'] ?? ''));
$subDir   = basename((string)($_GET['dir'] ?? ''));

if ($fileName === '' || $fileName === '.' || $fileName === '..') {
    header('Location: home.php');
    exit();
}

//Ustalenie właściwego katalogu (
$activeDir = $baseAbsDir;
if ($subDir !== '' && $subDir !== '.' && $subDir !== '..' && is_dir($baseAbsDir . '/' . $subDir)) {
    $activeDir = $baseAbsDir . '/' . $subDir;
}

$filePath = $activeDir . '/' . $fileName;

//Weryfikacja, czy plik fizycznie istnieje na serwerze
if (!is_file($filePath)) {
    header('Location: home.php?msg=not_found');
    exit();
}

//Nagłówki HTTP wymuszające pobranie pliku przez przeglądarkę
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . str_replace(['"', "\r", "\n"], '', $fileName) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));


if (ob_get_level()) {
    ob_end_clean();
}

//Wysłanie zawartości pliku do użytkownika
readfile($filePath);
exit();