<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', email='$email', jurusan='$jurusan' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>