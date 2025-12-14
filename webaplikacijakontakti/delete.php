<?php
include "connect.php";

if (!isset($_POST['kontakt_id'])) {
    die("Nije prosleđen ID.");
}

$id = intval($_POST['kontakt_id']);

$query = "DELETE FROM kontakti WHERE kontakt_id = $id";

if (mysqli_query($conn, $query)) {
    header("Location: index.php?msg=deleted");
    exit;
} else {
    echo "Greška: " . mysqli_error($conn);
}
?>