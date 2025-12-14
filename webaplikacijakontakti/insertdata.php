<?php
include "connect.php";

$ime = $_POST['ime'];
$prezime = $_POST['prezime'];
$telefon = $_POST['telefon'];
$email = $_POST['email'];
$adresa = $_POST['adresa'];

$sql = "INSERT INTO kontakti (ime, prezime, broj_telefona, email, adresa)
        VALUES ('$ime', '$prezime', '$telefon', '$email', '$adresa')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    
} else {
    echo "Greška: " . $conn->error;
}

$conn->close();
?>