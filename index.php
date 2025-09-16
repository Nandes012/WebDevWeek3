<?php
include "Connection.php";

$sql = "SELECT id, nama, nim, jurusan, email, foto FROM mahasiswa";
$result = mysqli_query($conn, $sql);
$mahasiswa = [];
if ($result) {
    $mahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) td {
            background-color: #fafafa;
        }
        .actions a {
            margin-right: 8px;
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
        }
        .edit { background-color: #28a745; }
        .delete { background-color: #dc3545; }
        .add-btn {
            display: inline-block;
            margin: 20px;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Daftar Mahasiswa</h1>

    <!-- Tombol ke halaman tambah data -->
    <a href="Add.php" class="add-btn">+ Tambah Mahasiswa</a>

    <?php if (count($mahasiswa) > 0) : ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($mahasiswa as $row): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['nim']; ?></td>
            <td><?php echo $row['jurusan']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <img src="images/<?php echo $row['foto']; ?>" alt="Foto" style="width:60px; height:60px; object-fit:cover;">
            </td>
            <td class="actions">
                <a href="update.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Yakin hapus data ini?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p style="text-align:center;">Tidak ada data</p>
    <?php endif; ?>
</body>
</html>
