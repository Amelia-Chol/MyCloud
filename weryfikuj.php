<?php
declare(strict_types=1);
session_start();

$user = htmlentities($_POST['user'] ?? '', ENT_QUOTES, "UTF-8");
$pass = htmlentities($_POST['pass'] ?? '', ENT_QUOTES, "UTF-8");
require_once 'db.php';
$result = mysqli_query($link, "SELECT * FROM users WHERE username='$user'");
$rekord = mysqli_fetch_array($result);

if (!$rekord) {
    mysqli_close($link);
    header('Location: login.php?error=no_user&user=' . urlencode($user));
    exit();
} elseif ($rekord['password'] !== $pass) {
    mysqli_close($link);
    header('Location: login.php?error=wrong_pass&user=' . urlencode($user));
    exit();
} else {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $user;
    $_SESSION['avatar'] = !empty($rekord['avatar']) ? $rekord['avatar'] : 'avatars/default.png';
    
    mysqli_close($link);
    header('Location: home.php');
    exit();
}
?>