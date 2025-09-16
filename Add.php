<?php
include "Connection.php";

if (isset($_POST["Submit"])) {   // match button name
    $nama    = $_POST["nama"];
    $nim     = $_POST["nim"];
    $jurusan = $_POST["jurusan"];
    $email   = $_POST["email"];
    $foto    = $_FILES["foto"]["name"];
    $tmp     = $_FILES["foto"]["tmp_name"];

    $folder = "images/";  // make sure folder exists inside your project

    if (move_uploaded_file($tmp, $folder . $foto)) {
        $sql = "INSERT INTO mahasiswa (nama, nim, jurusan, email, foto)
                VALUES ('$nama','$nim','$jurusan','$email','$foto')";
        
        if (mysqli_query($conn, $sql)) {
            $last_id = mysqli_insert_id($conn); // get the new auto increment id
            echo "Data berhasil disimpan dengan ID: $last_id <a href='index.php'>Lihat Data</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Upload foto gagal!";
    }
}
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">
        Nama    : <input type="text" name="nama" required><br><br>
        NIM     : <input type="text" name="nim" required><br><br>
        Jurusan : <input type="text" name="jurusan" required><br><br>
        Email   : <input type="email" name="email" required><br><br>
        Foto    : <input type="file" name="foto" required><br><br>
        <button type="submit" name="Submit">Simpan</button>
    </form>
</body>
</html>
