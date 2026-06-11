<?php
// Zahtev 4: Uključivanje klase za rukovanje transakcijama koja implementira CRUD interfejs
require_once 'classes/Transakcija.php';

// Zahtev 2: Pokretanje sesije radi praćenja ulogovanog korisnika
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}

// Zahtev 2: Bezbednosna provera - ako korisnik nije ulogovan, preusmeri ga na login.php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Instanciranje objekta klase Transakcija (OOP princip)
$transakcijaObj = new Transakcija();

// Zahtev 4: CREATE operacija - Obrada forme za dodavanje nove transakcije
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dodaj'])) {
    $transakcijaObj->create([
        'tip' => $_POST['tip'],
        'iznos' => $_POST['iznos'],
        'opis' => $_POST['opis']
    ]);
    header("Location: dashboard.php"); // Osvežavanje stranice radi sprečavanja duplog slanja podataka
    exit();
}

// Zahtev 4: DELETE operacija - Brisanje transakcije na osnovu prosleđenog ID-ja kroz URL
if (isset($_GET['obrisi'])) {
    $transakcijaObj->delete($_GET['obrisi']);
    header("Location: dashboard.php"); // Osvežavanje stranice nakon brisanja
    exit();
}

// Zahtev 4: READ operacija - Preuzimanje svih transakcija iz baze za trenutno ulogovanog korisnika
$sveTransakcije = $transakcijaObj->read();

// Zahtev 3: Biznis logika i praćenje štednih ciljeva - Proračun trenutnog stanja na osnovu prihoda i rashoda
$ukupno = 0;
foreach ($sveTransakcije as $t) {
    if ($t['tip'] == 'prihod') {
        $ukupno += $t['iznos'];
    } else {
        $ukupno -= $t['iznos'];
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Kontrolna Tabla</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Kućni Budžet (Korisnik: <?= $_SESSION['user_ime'] ?>)</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm fw-medium px-3">Odjavi se</a>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-success text-white p-3 shadow-sm">
                    <h5>Trenutno Stanje</h5>
                    <h2><?= number_format($ukupno, 2) ?> RSD</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card p-4 shadow-sm">
                    <h5 class="mb-3">Nova Transakcija</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Tip</label>
                            <select name="tip" class="form-control">
                                <option value="prihod">Prihod</option>
                                <option value="rashod">Rashod</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Iznos</label>
                            <input type="number" step="0.01" name="iznos" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Opis troška</label>
                            <input type="text" name="opis" class="form-control" required>
                        </div>
                        <button type="submit" name="dodaj" class="btn btn-primary w-100">Evidentiraj</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h5 class="mb-3">Istorija Transakcija</h5>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Tip</th>
                                <th>Iznos</th>
                                <th>Opis</th>
                                <th>Akcija</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($sveTransakcije as $t): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-<?= $t['tip'] == 'prihod' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($t['tip']) ?>
                                    </span>
                                </td>
                                <td><?= number_format($t['iznos'], 2) ?> RSD</td>
                                <td><?= htmlspecialchars($t['opis']) ?></td>
                                <td>
                                    <a href="dashboard.php?obrisi=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Obriši stavku?')">Obriši</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>