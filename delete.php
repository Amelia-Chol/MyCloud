<?php declare(strict_types=1);
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

$username   = (string)$_SESSION['username'];
$baseRelDir = $_SESSION['home_dir'] ?? ('storage/' . $username);
$baseAbsDir = __DIR__ . '/' . $baseRelDir;

//Nazwa pliku lub folderu do usunięcia 
$item = basename((string)($_GET['item'] ?? ''));
//Opcjonalny podkatalog, w którym aktualnie znajduje się użytkownik
$subDir = basename((string)($_GET['dir'] ?? ''));

if ($item === '' || $item === '.' || $item === '..') {
    header('Location: home.php');
    exit();
}

$activeDir = $baseAbsDir;
$redirectUrl = 'home.php';

if ($subDir !== '' && $subDir !== '.' && $subDir !== '..' && is_dir($baseAbsDir . '/' . $subDir)) {
    $activeDir = $baseAbsDir . '/' . $subDir;
    $redirectUrl = 'home.php?dir=' . urlencode($subDir);
}

$targetPath = $activeDir . '/' . $item;

if (!file_exists($targetPath)) {
    header('Location: ' . $redirectUrl . ($subDir !== '' ? '&' : '?') . 'msg=not_found');
    exit();
}

//Usuwanie pliku lub podkatalogu
if (is_file($targetPath)) {
    if (unlink($targetPath)) {
        $status = 'deleted';
    } else {
        $status = 'delete_error';
    }
} elseif (is_dir($targetPath)) {
    //Usunięcie wszystkich plików wewnątrz podkatalogu przed wywołaniem rmdir()
    $insideItems = scandir($targetPath);
    if ($insideItems !== false) {
        foreach ($insideItems as $inside) {
            if ($inside === '.' || $inside === '..') {
                continue;
            }
            $insidePath = $targetPath . '/' . $inside;
            if (is_file($insidePath)) {
                unlink($insidePath);
            }
        }
    }

    if (rmdir($targetPath)) {
        $status = 'deleted';
    } else {
        $status = 'delete_error';
    }
} else {
    $status = 'delete_error';
}

$sep = str_contains($redirectUrl, '?') ? '&' : '?';
header('Location: ' . $redirectUrl . $sep . 'msg=' . $status);
exit();