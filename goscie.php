<?php declare(strict_types=1);  /* Ta linia musi byc pierwsza */ ?>
<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit();
}
require_once 'db.php';
$result = $conn->query("SELECT * FROM goscieportalu ORDER BY datetime DESC");

function formatujPrzegladarke(string $ua): string {
    $system = '';
    if (str_contains($ua, 'Windows NT 10.0')) $system = 'Windows 10/11';
    elseif (str_contains($ua, 'Windows')) $system = 'Windows';
    elseif (str_contains($ua, 'Android')) $system = 'Android';
    elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) $system = 'iOS';
    elseif (str_contains($ua, 'Mac OS X')) $system = 'macOS';
    elseif (str_contains($ua, 'Linux')) $system = 'Linux';

    $sysLabel = $system ? " ({$system})" : "";

    if (preg_match('/OPR\/([0-9]+)/', $ua, $m)) {
        return 'Opera ' . $m[1] . $sysLabel;
    }
    if (preg_match('/Edg\/([0-9]+)/', $ua, $m)) {
        return 'Edge ' . $m[1] . $sysLabel;
    }
    if (preg_match('/Chrome\/([0-9]+)/', $ua, $m) && !str_contains($ua, 'Edg/')) {
        return 'Chrome ' . $m[1] . $sysLabel;
    }
    if (preg_match('/Firefox\/([0-9]+)/', $ua, $m)) {
        return 'Firefox ' . $m[1] . $sysLabel;
    }
    if (preg_match('/Version\/([0-9]+).*Safari/', $ua, $m)) {
        return 'Safari ' . $m[1] . $sysLabel;
    }

    return htmlspecialchars($ua);
}

$geoCache = [];
function pobierzGeo(string $ip, array &$cache): ?object {
    if ($ip === '' || $ip === '127.0.0.1' || $ip === '::1') {
        return null;
    }
    if (array_key_exists($ip, $cache)) {
        return $cache[$ip];
    }

    $ctx = stream_context_create(['http' => ['timeout' => 2]]);
    $json = @file_get_contents("http://ipinfo.io/{$ip}/geo", false, $ctx);
    $details = $json ? json_decode($json) : null;

    $cache[$ip] = is_object($details) ? $details : null;
    return $cache[$ip];
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">  
    <meta name="description" content="Twój Opis">
    <meta name="author" content="Twoje dane">
    <meta name="keywords" content="Twoje słowa kluczowe">
    <title>Cholewińska</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap5.min.css">
    <style type="text/css" class="init"></style>
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="twoj_js.js?v=<?php echo filemtime('twoj_js.js'); ?>"></script>
    <script>
        $(document).ready(function() {
            $('#tabelaGosci').DataTable({
                order: [[0, 'desc']],
                language: {
                    search: "Szukaj:",
                    lengthMenu: "Pokaż _MENU_ wpisów",
                    info: "Pozycje od _START_ do _END_ z _TOTAL_ łącznie",
                    infoEmpty: "Pozycji 0 z 0 dostępnych",
                    infoFiltered: "(filtrowanie spośród _MAX_ dostępnych pozycji)",
                    zeroRecords: "Nie znaleziono pasujących pozycji",
                    paginate: {
                        first: "Pierwsza",
                        previous: "Poprzednia",
                        next: "Następna",
                        last: "Ostatnia"
                    }
                }
            });
        });
    </script>
</head>

<body onload="myLoadHeader()">
    <div id='myHeader'> </div>  
    <main> 
        <section class="sekcja1">   
            <div class="container-fluid bg-white p-4 rounded shadow-sm border">
                <h3>Rejestr gości portalu</h3>
                <hr>
                <div class="table-responsive">
                    <table id="tabelaGosci" class="table table-striped table-bordered table-sm align-middle" style="width:100%; font-size: 0.85rem;">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Data i czas wizyty</th>
                                <th>Adres IP</th>
                                <th>Lokalizacja</th>
                                <th>Współrzędne</th>
                                <th>Google Maps</th>
                                <th>Przeglądarka</th>
                                <th>Rozdzielczość ekranu</th>
                                <th>Rozmiar okna</th>
                                <th>Głębia kolorów</th>
                                <th>Cookies</th>
                                <th>Java</th>
                                <th>Język</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <?php
                                    $ip = trim((string)$row['ipaddress']);
                                    $details = pobierzGeo($ip, $geoCache);
                                    $loc = $details->loc ?? '';

                                    $miejsceCzesci = array_filter([
                                        $details->country ?? '',
                                        $details->region ?? '',
                                        $details->city ?? ''
                                    ]);
                                    $lokalizacjaTekst = !empty($miejsceCzesci) ? implode(', ', $miejsceCzesci) : 'Brak danych';
                                    ?>
                                    <tr>
                                        <td><?php echo (int)$row['id']; ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['datetime']); ?></td>
                                        <td><?php echo htmlspecialchars($ip); ?></td>
                                        <td><?php echo htmlspecialchars($lokalizacjaTekst); ?></td>
                                        <td><?php echo ($loc !== '') ? htmlspecialchars($loc) : '<span class="text-muted">Brak</span>'; ?></td>
                                        <td>
                                            <?php if ($loc !== ''): ?>
                                                <a href="https://www.google.pl/maps/place/<?php echo htmlspecialchars($loc); ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2">
                                                    LINK
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Brak</span>
                                            <?php endif; ?>
                                        </td>
                                        <td title="<?php echo htmlspecialchars((string)$row['user_agent']); ?>">
                                            <?php echo formatujPrzegladarke((string)$row['user_agent']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars((string)$row['screen_res']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['window_res']); ?></td>
                                        <td><?php echo (int)$row['color_depth']; ?>-bit</td>
                                        <td><?php echo ((int)$row['cookies_enabled'] === 1 || $row['cookies_enabled'] === 'TAK') ? 'TAK' : 'NIE'; ?></td>
                                        <td><?php echo ((int)$row['java_enabled'] === 1 || $row['java_enabled'] === 'TAK') ? 'TAK' : 'NIE'; ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['browser_lang']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main> 
    <?php require_once 'footer.php'; ?>         
</body>
</html>
<?php $conn->close(); ?>