<?php
require_once 'classes/User.php';
$greska = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User();
    if ($user->login($_POST['email'], $_POST['lozinka'])) {
        header("Location: dashboard.php");
        exit();
    } else {
        $greska = "<div class='alert alert-danger'>Pogrešni podaci!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 400px;">
        <div class="card p-4 shadow">
            <h4 class="text-center mb-3">Prijava</h4>
            <?= $greska ?>
            <form method="POST">
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label>Lozinka</label><input type="password" name="lozinka" class="form-control" required></div>
                <button type="submit" class="btn btn-success w-100">Prijavi se</button>
            </form>
            <p class="mt-3 text-center"><a href="registracija.php">Nemaš nalog? Registruj se</a></p>
        </div>
    </div>
</body>
</html>