<?php
$user = htmlentities($_POST['user'], ENT_QUOTES, "UTF-8");
$pass1 = htmlentities($_POST['pass1'], ENT_QUOTES, "UTF-8");
$pass2 = htmlentities($_POST['pass2'], ENT_QUOTES, "UTF-8");

if (empty($user) || empty($pass1) || empty($pass2) || $pass1 !== $pass2) {
    header('Location: rejestruj.php');
    exit();
}
//login może zawierać wyłącznie znaki bezpieczne dla nazw katalogów 
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $user)) {
    header('Location: rejestruj.php?error=invalid_chars&user=' . urlencode($user));
    exit();
}

require_once 'db.php';
$check = mysqli_query($link, "SELECT id FROM users WHERE username='$user'");
if (mysqli_num_rows($check) > 0) {
    mysqli_close($link);
    header('Location: rejestruj.php?error=exists&user=' . urlencode($user));
    exit();
}

$avatar_path = "avatars/default.png";

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['avatar']['tmp_name'];
    $file_name = time() . "_" . basename($_FILES['avatar']['name']);
    $target_dir = "avatars/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true); 
    }

    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($file_tmp, $target_file)) {
        $avatar_path = $target_file;
    }
}

$sql = "INSERT INTO users (username, password, avatar) VALUES ('$user', '$pass1', '$avatar_path')";
if (mysqli_query($link, $sql)) {
    //utworzenie katalogu macierzystego użytkownika o nazwie takiej jak jego login
    $homeDir = __DIR__ . '/storage/' . $user;
    if (!is_dir($homeDir)) { 
        mkdir($homeDir, 0755, true);
    }
    mysqli_close($link);
    header('Location: rejestruj.php?success=1');
    exit();
} else {
    echo "Błąd podczas rejestracji: " . mysqli_error($link);
    mysqli_close($link);
}
?>