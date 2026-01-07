<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h2>Daftar Mahasiswa</h2>
    <a href="create.php" class="btn btn-add">+ Tambah Mahasiswa</a>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM mahasiswa";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['jurusan']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>