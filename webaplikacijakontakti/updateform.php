<?php
include "connect.php";

if (!isset($_POST['kontakt_id'])) {
    die("Nije prosleđen ID kontakta.");
}

$id = intval($_POST['kontakt_id']);

$query = mysqli_query($conn, "SELECT * FROM kontakti WHERE kontakt_id = $id");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Kontakt ne postoji u bazi.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izmena kontakta</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5 mb-5" style="max-width:600px;">

    <div class="page-header text-center mb-4">
        <h2>✏️ Izmena kontakta</h2>
    </div>

    <div class="card p-4 shadow-sm">

        <form action="updatedata.php" method="POST">

            <input type="hidden" name="kontakt_id" value="<?php echo $data['kontakt_id']; ?>">

            <div class="form-group">
                <label>Ime</label>
                <input type="text" class="form-control" name="ime" value="<?php echo $data['ime']; ?>" required>
            </div>

            <div class="form-group">
                <label>Prezime</label>
                <input type="text" class="form-control" name="prezime" value="<?php echo $data['prezime']; ?>" required>
            </div>

            <div class="form-group">
                <label>Broj telefona</label>
                <input type="text" class="form-control" name="broj_telefona" value="<?php echo $data['broj_telefona']; ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $data['email']; ?>">
            </div>

            <div class="form-group">
                <label>Adresa</label>
                <input type="text" class="form-control" name="adresa" value="<?php echo $data['adresa']; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Sačuvaj izmene</button>
            <a href="index.php" class="btn btn-secondary ml-2">Nazad</a>

        </form>
    </div>
</div>

</body>
</html>
