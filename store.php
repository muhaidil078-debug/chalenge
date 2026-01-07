<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $sql = "INSERT INTO mahasiswa (nim, nama, email, jurusan) VALUES ('$nim', '$nama', '$email', '$jurusan')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>