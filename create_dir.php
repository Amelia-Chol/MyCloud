<?php declare(strict_types=1);
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: home.php');
    exit();
}

$username   = (string)$_SESSION['username'];
$baseRelDir = $_SESSION['home_dir'] ?? ('storage/' . $username);
$baseAbsDir = __DIR__ . '/' . $baseRelDir;

$folderName = trim((string)($_POST['folder_name'] ?? ''));

//Walidacja nazwy podkatalogu

if ($folderName === '' || !preg_match('/^[a-zA-ZąćęłńóśźżĄĆĘŁŃÓŚŹŻ0-9_-]+$/u', $folderName)) {
    header('Location: home.php?msg=invalid_dir');
    exit();
}

$targetDir = $baseAbsDir . '/' . $folderName;

if (is_dir($targetDir)) {
    header('Location: home.php?msg=dir_exists');
    exit();
}

//Tworzenie podkatalogu wewnątrz katalogu macierzystego
if (mkdir($targetDir, 0755)) {
    header('Location: home.php?msg=dir_created');
} else {
    header('Location: home.php?msg=dir_error');
}
exit();