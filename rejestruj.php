<!doctype html>
<html lang="pl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cholewińska</title>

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
      .form-signup {
        width: 100%;
        max-width: 380px;
        padding: 15px;
        margin: auto;
      }
      .form-floating {
        margin-bottom: 1rem;
      }
    </style>
  </head>
  <body class="text-center">

<main class="form-signup">
  <form action="add.php" method="post" enctype="multipart/form-data" id="registerForm" novalidate>
    <h1 class="h3 mb-3 fw-normal">Zarejestruj się</h1>

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
      <div class="alert alert-success alert-dismissible fade show text-start py-2 mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> Konto zostało pomyślnie utworzone! Możesz się <a href="login.php" class="alert-link">zalogować</a>.
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show text-start py-2 mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> Użytkownik o takiej nazwie już istnieje!
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php 
      $userValue = isset($_GET['user']) ? htmlspecialchars($_GET['user'], ENT_QUOTES, 'UTF-8') : '';
    ?>

    <div class="form-floating">
      <input type="text" name="user" class="form-control" id="floatingUser" placeholder="Login" value="<?php echo $userValue; ?>" required autocomplete="username">
      <label for="floatingUser">Nazwa użytkownika</label>
    </div>

    <div class="form-floating has-validation">
      <input type="password" name="pass1" class="form-control" id="pass1" placeholder="Hasło" required autocomplete="new-password" minlength="3">
      <label for="pass1">Hasło</label>
      <div class="valid-feedback text-start">Hasło jest poprawne.</div>
      <div class="invalid-feedback text-start">Hasło musi mieć min. 3 znaki.</div>
    </div>

    <div class="form-floating has-validation">
      <input type="password" name="pass2" class="form-control" id="pass2" placeholder="Powtórz hasło" required autocomplete="new-password">
      <label for="pass2">Powtórz hasło</label>
      <div class="valid-feedback text-start">Hasła są identyczne!</div>
      <div class="invalid-feedback text-start" id="pass2-feedback">Hasła nie są identyczne.</div>
    </div>

    <div class="mb-3 text-start">
      <label for="formFile" class="form-label text-muted small ms-1">Zdjęcie profilowe / Avatar (opcjonalnie)</label>
      <input class="form-control" type="file" name="avatar" id="formFile" accept="image/*">
    </div>

    <button class="w-100 btn btn-lg btn-primary" type="submit">
      <i class="bi bi-person-plus me-1"></i> Utwórz konto
    </button>

    <div class="mt-3">
      <a href="login.php" class="text-decoration-none">Masz już konto? Zaloguj się</a>
    </div>
  </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const form = document.getElementById('registerForm');
const pass1Input = document.getElementById('pass1');
const pass2Input = document.getElementById('pass2');
const pass2Feedback = document.getElementById('pass2-feedback');

function validatePassword() {
  if (pass1Input.value.length >= 3) {
    pass1Input.classList.remove('is-invalid');
    pass1Input.classList.add('is-valid');
  } else {
    pass1Input.classList.remove('is-valid');
    pass1Input.classList.add('is-invalid');
  }
}

pass1Input.addEventListener('input', () => {
  validatePassword();

  if (pass2Input.value !== '') {
    checkPasswordsMatch();
  }
});

function checkPasswordsMatch() {
  if (pass2Input.value === '') {
    pass2Input.classList.remove('is-valid');
    pass2Input.classList.add('is-invalid');
    pass2Feedback.textContent = 'Proszę powtórzyć hasło.';
  } else if (pass1Input.value !== pass2Input.value) {
    pass2Input.classList.remove('is-valid');
    pass2Input.classList.add('is-invalid');
    pass2Feedback.textContent = 'Hasła nie są identyczne!';
  } else {
    pass2Input.classList.remove('is-invalid');
    pass2Input.classList.add('is-valid');
  }
}

pass2Input.addEventListener('input', checkPasswordsMatch);

form.addEventListener('submit', function (event) {
  validatePassword();
  checkPasswordsMatch();

  if (document.querySelectorAll('.is-invalid').length > 0 || !form.checkValidity()) {
    event.preventDefault();
    event.stopPropagation();
  }
}, false);
</script>

  </body>
</html>