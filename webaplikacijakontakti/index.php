<?php
include "connect.php";
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Kontakti</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container mt-4">

    <!-- Page Header -->
    <div class="page-header">
        <h1>📇 Prikaz kontakata</h1>
    </div>

    <!-- Card Wrapper -->
    <div class="card p-4">

        <!-- Novi zapis -->
        <form method="post" action="insertform.php">
            <button type="submit" class="btn btn-success mb-3">+ Novi zapis</button>
        </form>

        <!-- Poruka o brisanju (ako je setovana) -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success">Kontakt uspešno obrisan!</div>
        <?php endif; ?>

        <!-- Tabela kontakata -->
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Prezime</th>
                <th>Broj telefona</th>
                <th>Email</th>
                <th>Adresa</th>
                <th>Datum kreiranja</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $records = mysqli_query($conn, "SELECT * FROM kontakti");
            while ($data = mysqli_fetch_array($records)) {
            ?>
                <tr>
                    <td><?php echo $data['kontakt_id']; ?></td>
                    <td><?php echo $data['ime']; ?></td>
                    <td><?php echo $data['prezime']; ?></td>
                    <td><?php echo $data['broj_telefona']; ?></td>
                    <td><?php echo $data['email']; ?></td>
                    <td><?php echo $data['adresa']; ?></td>
                    <td><?php echo $data['datum_kreiranja']; ?></td>

                    <!-- Edit dugme -->
                    <td>
                        <form method="post" action="updateform.php">
                            <input type="hidden" name="kontakt_id" value="<?php echo $data['kontakt_id']; ?>">
                            <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                        </form>
                    </td>

                    <!-- Delete dugme sa potvrdom -->
                    <td>
                        <form method="post" action="delete.php"
                              onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj kontakt?');">
                            <input type="hidden" name="kontakt_id" value="<?php echo $data['kontakt_id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JS za Bootstrap -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

</body>
</html>