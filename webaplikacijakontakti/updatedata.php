<?php
include "connect.php";

if (!isset($_POST['kontakt_id'])) {
    die("Greška: nije prosleđen ID kontakta.");
}

$id = intval($_POST['kontakt_id']);
$ime = $_POST['ime'];
$prezime = $_POST['prezime'];
$broj = $_POST['broj_telefona'];
$email = $_POST['email'];
$adresa = $_POST['adresa'];

$sql = "UPDATE kontakti 
        SET ime='$ime', prezime='$prezime', broj_telefona='$broj', email='$email', adresa='$adresa'
        WHERE kontakt_id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=updated");
    exit();
} else {
    echo "Greška pri update-u: " . mysqli_error($conn);
}
?>