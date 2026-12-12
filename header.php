<?php declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<div class="container">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top mt-0 mb-0 ms-0 me-0 pt-0 pb-0 ps-0 pe-0">
    <div class="container-fluid">

        <div class="collapse navbar-collapse" id="main_nav">

            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="goscie.php">
                             Goście portalu
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                             Diagnostyka i Sieć
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index1.php">1. </a></li>
                         
                        </ul>
                    </li>

                </ul>

                <div class="d-flex align-items-center my-2 my-lg-0 pe-2">

                    <?php $avatarPath = !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'avatars/default.png'; ?>

                    <img src="<?php echo htmlspecialchars($avatarPath); ?>"
                         alt="Avatar"
                         class="rounded-circle me-2"
                         style="width: 30px; height: 30px; object-fit: cover;">

                    <span class="text-white me-3 font-weight-bold">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>

                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Wyloguj
                    </a>

                </div>

            <?php else: ?>

                <div class="d-flex align-items-center my-2 my-lg-0 pe-2 ms-auto">
                    <a href="login.php" class="btn btn-outline-light btn-sm me-2">Zaloguj</a>
                    <a href="rejestruj.php" class="btn btn-light btn-sm">Zarejestruj</a>
                </div>

            <?php endif; ?>

        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    </div>
</nav>
</div>
</header>
