<?php 
include 'db.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h2>Edit Data Mahasiswa</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        <input type="text" name="nim" value="<?= $data['nim']; ?>" required>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
        <input type="email" name="email" value="<?= $data['email']; ?>" required>
        <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" required>
        <button type="submit" class="btn btn-edit">Update</button>
    </form>
</div>
</body>
</html>