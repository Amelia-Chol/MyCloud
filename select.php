<?php declare(strict_types=1); ?>
<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

$username = (string)$_SESSION['username'];
$subDir   = basename((string)($_GET['dir'] ?? ''));
if ($subDir === '.' || $subDir === '..') {
    $subDir = '';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Cholewińska - Wyślij plik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" src="twoj_js.js?v=<?php echo filemtime('twoj_js.js'); ?>"></script>
</head>
<body onload="myLoadHeader()">
    <div id="myHeader"></div>

    <main>
        <section class="sekcja1">
            <div class="container bg-white p-4 rounded shadow-sm border" style="max-width: 600px;">
                <h4 class="mb-3">
                    <i class="bi bi-cloud-upload text-success me-2"></i>Wyślij plik na serwer
                </h4>
                <p class="text-muted small">
                    Katalog docelowy: <strong><?php echo htmlspecialchars($username . ($subDir !== '' ? '/' . $subDir : '')); ?></strong>
                </p>
                <hr>

                <!-- Formularz zgodny ze schematem z instrukcji -->
                <form action="upload.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="dir" value="<?php echo htmlspecialchars($subDir); ?>">

                    <div class="mb-3">
                        <label for="fileToUpload" class="form-label">Select file to upload:</label>
                        <input type="file" class="form-control" name="fileToUpload" id="fileToUpload" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="home.php<?php echo $subDir !== '' ? '?dir=' . urlencode($subDir) : ''; ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Powrót
                        </a>
                        <input type="submit" class="btn btn-success" value="Upload" name="submit">
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php require_once 'footer.php'; ?>
</body>
</html>