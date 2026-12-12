<!doctype html>
<html lang="pl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logowanie - Cholewińska</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
      html, body {
        height: 100%;
      }

      body {
        display: flex;
        align-items: center;
        padding-top: 40px;
        padding-bottom: 40px;
        background-color: #f5f5f5;
      }

      .form-signin {
        width: 100%;
        max-width: 330px;
        padding: 15px;
        margin: auto;
      }

      .form-signin .checkbox {
        font-weight: 400;
      }

      .form-signin .form-floating:focus-within {
        z-index: 2;
      }

      .form-signin input[type="text"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
      }

      .form-signin input[type="password"] {
        margin-bottom: 10px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
      }
    </style>
  </head>
  <body class="text-center">
    
<main class="form-signin">
  <form action="weryfikuj.php" method="post">
    <h1 class="h3 mb-3 fw-normal">Zaloguj się</h1>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger py-2 mb-3 text-start small" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        <?php
          if ($_GET['error'] === 'no_user') {
              echo 'Użytkownik o podanym loginie nie istnieje!';
          } elseif ($_GET['error'] === 'wrong_pass') {
              echo 'Podane hasło jest nieprawidłowe!';
          } else {
              echo 'Wystąpił błąd logowania.';
          }
        ?>
      </div>
    <?php endif; ?>

    <?php $lastUser = isset($_GET['user']) ? htmlspecialchars($_GET['user'], ENT_QUOTES, 'UTF-8') : ''; ?>

    <div class="form-floating">
      <input type="text" name="user" class="form-control <?php echo (isset($_GET['error']) && $_GET['error'] === 'no_user') ? 'is-invalid' : ''; ?>" id="floatingInput" placeholder="Login" value="<?php echo $lastUser; ?>" required autocomplete="username">
      <label for="floatingInput">Nazwa użytkownika</label>
    </div>
    <div class="form-floating">
      <input type="password" name="pass" class="form-control <?php echo (isset($_GET['error']) && $_GET['error'] === 'wrong_pass') ? 'is-invalid' : ''; ?>" id="floatingPassword" placeholder="Hasło" required autocomplete="current-password">
      <label for="floatingPassword">Hasło</label>
    </div>

    <div class="checkbox mb-3">
      <label>
        <input type="checkbox" value="remember-me"> Zapamiętaj mnie
      </label>
    </div>
    
    <button class="w-100 btn btn-lg btn-primary" type="submit">Zaloguj się</button>
    
    <div class="mt-3">
      <a href="rejestruj.php">Nie masz konta? Zarejestruj się</a>
    </div>
  </form>
</main>

  </body>
</html>