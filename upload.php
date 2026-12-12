<?php declare(strict_types=1);
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES["fileToUpload"])) {
    header('Location: home.php');
    exit();
}

$username   = (string)$_SESSION['username'];
$target_dir = $_SESSION['home_dir'] ?? ('storage/' . $username);

//Jeśli plik wgrywany jest do podkatalogu, dopisujemy jego nazwę do $target_dir
$subDir = basename((string)($_POST['dir'] ?? ''));
$redirectUrl = 'home.php';

if ($subDir !== '' && $subDir !== '.' && $subDir !== '..' && is_dir(__DIR__ . '/' . $target_dir . '/' . $subDir)) {
    $target_dir .= '/' . $subDir;
    $redirectUrl = 'home.php?dir=' . urlencode($subDir);
}

$sep = str_contains($redirectUrl, '?') ? '&' : '?';

if ($_FILES["fileToUpload"]["error"] !== UPLOAD_ERR_OK) {
    header('Location: ' . $redirectUrl . $sep . 'msg=upload_error');
    exit();
}

$fileName = basename((string)$_FILES["fileToUpload"]["name"]);
$target_file = $target_dir . "/" . $fileName;
if (file_exists($target_file)) {
    $info = pathinfo($fileName);
    $nameOnly = $info['filename'];
    $ext = isset($info['extension']) && $info['extension'] !== '' ? '.' . $info['extension'] : '';
    $counter = 1;

    while (file_exists($target_dir . "/" . $nameOnly . "_" . $counter . $ext)) {
        $counter++;
    }
    $fileName = $nameOnly . "_" . $counter . $ext;
    $target_file = $target_dir . "/" . $fileName;
}

//Kopiowanie pliku do katalogu użytkownika i przekierowanie z odpowiednim komunikatem
if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    header('Location: ' . $redirectUrl . $sep . 'msg=uploaded&file=' . urlencode($fileName));
} else {
    header('Location: ' . $redirectUrl . $sep . 'msg=upload_error');
}
exit();