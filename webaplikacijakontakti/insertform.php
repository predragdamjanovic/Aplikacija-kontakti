<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novi kontakt</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5 mb-5" style="max-width:600px;">

    <div class="page-header text-center mb-4">
        <h2>📋 Unos novog kontakta</h2>
    </div>

    <div class="card p-4 shadow-sm">

        <form action="insertdata.php" method="POST">

            <div class="form-group">
                <label for="ime">Ime</label>
                <input type="text" class="form-control" id="ime" name="ime" required>
            </div>

            <div class="form-group">
                <label for="prezime">Prezime</label>
                <input type="text" class="form-control" id="prezime" name="prezime" required>
            </div>

            <div class="form-group">
                <label for="telefon">Broj telefona</label>
                <input type="text" class="form-control" id="telefon" name="telefon" required>
            </div>

            <div class="form-group">
                <label for="email">Email adresa</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>

            <div class="form-group">
                <label for="adresa">Adresa</label>
                <input type="text" class="form-control" id="adresa" name="adresa">
            </div>

            <button type="submit" class="btn btn-success">Sačuvaj kontakt</button>
            <a href="index.php" class="btn btn-secondary ml-2">Nazad</a>

        </form>
    </div>
</div>

<!-- JS za Bootstrap -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

</body>
</html>
