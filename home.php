<?php declare(strict_types=1);  /* Ta linia musi być pierwsza */ ?>
<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}

$username   = (string)$_SESSION['username'];
$baseRelDir = $_SESSION['home_dir'] ?? ('storage/' . $username);
$baseAbsDir = __DIR__ . '/' . $baseRelDir;

// Upewnienie się, że katalog macierzysty użytkownika istnieje
if (!is_dir($baseAbsDir)) {
    mkdir($baseAbsDir, 0755, true);
}

// Obsługa wejścia do podkatalogu katalogu macierzystego
$currentSubdir = '';
if (isset($_GET['dir']) && $_GET['dir'] !== '') {
    $candidate = basename((string)$_GET['dir']);
    if ($candidate !== '' && $candidate !== '.' && $candidate !== '..' && is_dir($baseAbsDir . '/' . $candidate)) {
        $currentSubdir = $candidate;
    }
}

$activeAbsDir = ($currentSubdir !== '') ? ($baseAbsDir . '/' . $currentSubdir) : $baseAbsDir;
$activeRelDir = ($currentSubdir !== '') ? ($baseRelDir . '/' . $currentSubdir) : $baseRelDir;

// Odczyt listy podkatalogów i plików 
$folders = [];
$files = [];

$items = scandir($activeAbsDir);
if ($items !== false) {
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $fullPath = $activeAbsDir . '/' . $item;
        if (is_dir($fullPath)) {
            $folders[] = $item;
        } elseif (is_file($fullPath)) {
            $files[] = [
                'name'  => $item,
                'size'  => filesize($fullPath),
                'mtime' => filemtime($fullPath)
            ];
        }
    }
}

sort($folders, SORT_NATURAL | SORT_FLAG_CASE);
usort($files, fn($a, $b) => strnatcasecmp($a['name'], $b['name']));

function formatujRozmiar(int $bytes): string {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 2) . ' MB';
}

// Rozpoznawanie typu multimediów do podglądu w przeglądarce
function wykryjTypMedia(string $filename): string {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'], true)) {
        return 'image';
    }
    if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
        return 'audio';
    }
    if (in_array($ext, ['mp4', 'webm', 'ogv'], true)) {
        return 'video';
    }
    return 'other';
}

// Komunikaty zwrotne po operacjach dyskowych
$msg = (string)($_GET['msg'] ?? '');
$uploadedName = htmlspecialchars((string)($_GET['file'] ?? ''));
$alertHtml = '';
$komunikaty = [
    'dir_created'  => ['success', 'Podkatalog został pomyślnie utworzony.'],
    'dir_exists'   => ['warning', 'Podkatalog o takiej nazwie już istnieje.'],
    'invalid_dir'  => ['danger',  'Nieprawidłowa nazwa podkatalogu (dozwolone litery, cyfry, _ oraz -).'],
    'deleted'      => ['success', 'Wybrany element został usunięty.'],
    'uploaded'     => ['success', $uploadedName !== '' ? "Plik „{$uploadedName}” został pomyślnie przesłany na dysk sieciowy." : 'Plik został pomyślnie przesłany na dysk sieciowy.'],
    'upload_error' => ['danger',  'Nie udało się przesłać pliku (sprawdź rozmiar lub wybór pliku).'],
    'delete_error' => ['danger',  'Wystąpił błąd podczas usuwania elementu.'],
    'dir_error'    => ['danger',  'Wystąpił błąd podczas tworzenia podkatalogu.'],
];
if (isset($komunikaty[$msg])) {
    [$typAlertu, $trescAlertu] = $komunikaty[$msg];
    $alertHtml = '<div class="alert alert-' . $typAlertu . ' alert-dismissible fade show">' . $trescAlertu . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">  
	<meta name="description" content="MyCloud - Dysk sieciowy">
	<meta name="author" content="Cholewińska">
	<meta name="keywords" content="MyCloud, chmura, pliki">
	<title>Cholewińska</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap5.min.css">
	<style type="text/css" class="init"></style>
	<link rel="stylesheet" type="text/css" href="twoj_css.css">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
	<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap5.min.js"></script>
	<script type="text/javascript" src="twoj_js.js?v=<?php echo filemtime('twoj_js.js'); ?>"></script> 
</head>

<body onload="myLoadHeader()">
	<div id='myHeader'> </div>	
	<main> 
		<section class="sekcja1">	
			<div class="container bg-white p-4 rounded shadow-sm border">
                <?php echo $alertHtml; ?>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="mb-1">
                            <i class="bi bi-cloud-fill text-primary me-2"></i>Mój dysk sieciowy
                        </h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="home.php" class="text-decoration-none">
                                        <i class="bi bi-house-door-fill"></i> <?php echo htmlspecialchars($username); ?>
                                    </a>
                                </li>
                                <?php if ($currentSubdir !== ''): ?>
                                    <li class="breadcrumb-item active" aria-current="page">
                                        <?php echo htmlspecialchars($currentSubdir); ?>
                                    </li>
                                <?php endif; ?>
                            </ol>
                        </nav>
                    </div>

                    <!-- Przyciski operacji dyskowych -->
                    <div class="d-flex flex-wrap gap-2">
                        <!-- Przejście do formularza select.php -->
                        <a href="select.php<?php echo $currentSubdir !== '' ? '?dir=' . urlencode($currentSubdir) : ''; ?>" class="btn btn-success btn-sm" title="Wyślij plik z dysku lokalnego">
                            <i class="bi bi-cloud-upload fs-6 me-1"></i> Wyślij plik
                        </a>

                        <?php if ($currentSubdir === ''): ?>
            
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newFolderModal" title="Utwórz nowy podkatalog">
                                <i class="bi bi-folder-plus fs-6 me-1"></i> Nowy podkatalog
                            </button>
                        <?php else: ?>
                            <!-- Powrót do katalogu macierzystego -->
                            <a href="home.php" class="btn btn-outline-secondary btn-sm" title="Powrót do katalogu macierzystego">
                                <i class="bi bi-arrow-90deg-up fs-6 me-1"></i> Level up
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <?php if (empty($folders) && empty($files)): ?>
                    <div class="alert alert-light border text-center py-5 text-muted">
                        <i class="bi bi-folder2-open fs-1 d-block mb-2"></i>
                        Ten katalog jest obecnie pusty. Użyj przycisków powyżej, aby utworzyć podkatalog lub wysłać pliki.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 42%;">Nazwa</th>
                                    <th style="width: 13%;">Typ</th>
                                    <th style="width: 13%;">Rozmiar</th>
                                    <th style="width: 17%;">Data modyfikacji</th>
                                    <th style="width: 15%;" class="text-end">Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Lista podkatalogów -->
                                <?php foreach ($folders as $folder): ?>
                                    <tr>
                                        <td>
                                            <a href="home.php?dir=<?php echo urlencode($folder); ?>" class="text-decoration-none fw-semibold">
                                                <i class="bi bi-folder-fill text-warning fs-5 me-2"></i><?php echo htmlspecialchars($folder); ?>
                                            </a>
                                        </td>
                                        <td><span class="badge bg-warning text-dark">Folder</span></td>
                                        <td>—</td>
                                        <td><?php echo date('Y-m-d H:i', filemtime($activeAbsDir . '/' . $folder)); ?></td>
                                        <td class="text-end">
                                            <!-- Ikona usuwania podkatalogu -->
                                            <a href="delete.php?item=<?php echo urlencode($folder); ?>"
                                               onclick="return confirm('Czy na pewno chcesz usunąć podkatalog „<?php echo htmlspecialchars($folder, ENT_QUOTES); ?>” wraz z jego zawartością?');"
                                               class="btn btn-sm btn-outline-danger" title="Usuń podkatalog">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <!-- Lista plików -->
                                <?php foreach ($files as $file): ?>
                                    <?php
                                    $fileUrl = $activeRelDir . '/' . rawurlencode($file['name']);
                                    $mediaType = wykryjTypMedia($file['name']);
                                    $dirQuery = ($currentSubdir !== '') ? ('&dir=' . urlencode($currentSubdir)) : '';
                                    $downloadHref = 'download.php?file=' . urlencode($file['name']) . $dirQuery;

                                    $ikonaPliku = 'bi-file-earmark-text text-secondary';
                                    if ($mediaType === 'audio') $ikonaPliku = 'bi-file-earmark-music text-success';
                                    elseif ($mediaType === 'video') $ikonaPliku = 'bi-file-earmark-play text-danger';
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if ($mediaType === 'image'): ?>
                                                <!-- Miniatura obrazka otwierająca pełny rozmiar po kliknięciu -->
                                                <a href="#" onclick="otworzPodglad('<?php echo htmlspecialchars($fileUrl, ENT_QUOTES); ?>', 'image', '<?php echo htmlspecialchars($file['name'], ENT_QUOTES); ?>'); return false;" class="text-decoration-none me-2">
                                                    <img src="<?php echo htmlspecialchars($fileUrl); ?>" alt="<?php echo htmlspecialchars($file['name']); ?>" class="rounded border" style="width: 36px; height: 36px; object-fit: cover;">
                                                </a>
                                            <?php else: ?>
                                                <i class="bi <?php echo $ikonaPliku; ?> fs-5 me-2"></i>
                                            <?php endif; ?>

                                            <!-- Kliknięcie nazwy pliku pobiera go na dysk lokalny -->
                                            <a href="<?php echo $downloadHref; ?>" class="text-decoration-none text-dark fw-medium" title="Kliknij, aby pobrać plik">
                                                <?php echo htmlspecialchars($file['name']); ?>
                                            </a>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?php echo strtoupper(pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'PLIK'); ?></span></td>
                                        <td><?php echo formatujRozmiar((int)$file['size']); ?></td>
                                        <td><?php echo date('Y-m-d H:i', (int)$file['mtime']); ?></td>
                                        <td class="text-end text-nowrap">
                                            <!-- Podgląd/odtwarzanie multimediów w przeglądarce -->
                                            <?php if ($mediaType !== 'other'): ?>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-info me-1"
                                                        onclick="otworzPodglad('<?php echo htmlspecialchars($fileUrl, ENT_QUOTES); ?>', '<?php echo $mediaType; ?>', '<?php echo htmlspecialchars($file['name'], ENT_QUOTES); ?>');"
                                                        title="Podgląd / Odtwórz w przeglądarce">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            <?php endif; ?>

                                            <!-- Pobieranie pliku na dysk lokalny -->
                                            <a href="<?php echo $downloadHref; ?>"
                                               class="btn btn-sm btn-outline-primary me-1" title="Pobierz plik">
                                                <i class="bi bi-download"></i>
                                            </a>

                                            <!-- Usuwanie pliku -->
                                            <a href="delete.php?item=<?php echo urlencode($file['name']) . $dirQuery; ?>"
                                               onclick="return confirm('Czy na pewno chcesz usunąć plik „<?php echo htmlspecialchars($file['name'], ENT_QUOTES); ?>”?');"
                                               class="btn btn-sm btn-outline-danger" title="Usuń plik">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
			</div>	
		</section>
	</main>	

    <!--Tworzenie nowego podkatalogu -->
    <?php if ($currentSubdir === ''): ?>
    <div class="modal fade" id="newFolderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="create_dir.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-folder-plus text-primary me-2"></i>Utwórz nowy podkatalog</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                </div>
                <div class="modal-body">
                    <label for="folder_name" class="form-label">Nazwa podkatalogu:</label>
                    <input type="text" class="form-control" id="folder_name" name="folder_name" placeholder="" pattern="[a-zA-ZąćęłńóśźżĄĆĘŁŃÓŚŹŻ0-9_-]+" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-primary">Utwórz</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!--Podgląd obrazów, audio i wideo w przeglądarce -->
    <div class="modal fade" id="mediaPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mediaPreviewTitle">Podgląd pliku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                </div>
                <div class="modal-body text-center bg-light" id="mediaPreviewBody">
                </div>
            </div>
        </div>
    </div>

    <script>
    function otworzPodglad(url, typ, nazwa) {
        const titleEl = document.getElementById('mediaPreviewTitle');
        const bodyEl  = document.getElementById('mediaPreviewBody');
        titleEl.textContent = nazwa;
        bodyEl.innerHTML = '';

        if (typ === 'image') {
            const img = document.createElement('img');
            img.src = url;
            img.alt = nazwa;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.maxHeight = '70vh';
            bodyEl.appendChild(img);
        } else if (typ === 'audio') {
            const audio = document.createElement('audio');
            audio.src = url;
            audio.controls = true;
            audio.className = 'w-100 my-3';
            bodyEl.appendChild(audio);
        } else if (typ === 'video') {
            const video = document.createElement('video');
            video.src = url;
            video.controls = true;
            video.className = 'w-100 rounded';
            video.style.maxHeight = '70vh';
            bodyEl.appendChild(video);
        }

        const modal = new bootstrap.Modal(document.getElementById('mediaPreviewModal'));
        modal.show();
    }

    //Zatrzymanie odtwarzania dźwięku/wideo po zamknięciu okna podglądu
    document.getElementById('mediaPreviewModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('mediaPreviewBody').innerHTML = '';
    });
    </script>

</body>
</html>