<?php
require_once 'classes/User.php';
$obavestenje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User();
    if ($user->register($_POST['ime'], $_POST['email'], $_POST['lozinka'])) {
        $obavestenje = "<div class='alert alert-success'>Uspešno! <a href='login.php'>Prijavi se</a></div>";
    } else {
        $obavestenje = "<div class='alert alert-danger'>Greška pri registraciji.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 400px;">
        <div class="card p-4 shadow">
            <h4 class="text-center mb-3">Registracija</h4>
            <?= $obavestenje ?>
            <form method="POST">
                <div class="mb-3"><label>Ime</label><input type="text" name="ime" class="form-control" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label>Lozinka</label><input type="password" name="lozinka" class="form-control" required></div>
                <button type="submit" class="btn btn-primary w-100">Registruj se</button>
            </form>
            <p class="mt-3 text-center"><a href="login.php">Imaš nalog? Prijavi se</a></p>
        </div>
    </div>
</body>
</html>