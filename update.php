<?php
include "Connection.php";

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data lama
    $sql = "SELECT * FROM mahasiswa WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $mahasiswa = mysqli_fetch_assoc($result);

    if (!$mahasiswa) {
        die("Data tidak ditemukan!");
    }
}

// Jika form disubmit
if (isset($_POST['Update'])) {
    $nama    = $_POST["nama"];
    $nim     = $_POST["nim"];
    $jurusan = $_POST["jurusan"];
    $email   = $_POST["email"];

    // Jika foto baru diupload
    if ($_FILES["foto"]["name"] != "") {
        $foto = $_FILES["foto"]["name"];
        $tmp  = $_FILES["foto"]["tmp_name"];
        $folder = "images/";
        move_uploaded_file($tmp, $folder . $foto);
    } else {
        $foto = $mahasiswa['foto']; // pakai foto lama
    }

    // Update database
    $sql = "UPDATE mahasiswa 
            SET nama='$nama', nim='$nim', jurusan='$jurusan', email='$email', foto='$foto' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // kembali ke daftar
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form method="POST" enctype="multipart/form-data">
        Nama    : <input type="text" name="nama" value="<?php echo $mahasiswa['nama']; ?>" required><br><br>
        NIM     : <input type="text" name="nim" value="<?php echo $mahasiswa['nim']; ?>" required><br><br>
        Jurusan : <input type="text" name="jurusan" value="<?php echo $mahasiswa['jurusan']; ?>" required><br><br>
        Email   : <input type="email" name="email" value="<?php echo $mahasiswa['email']; ?>" required><br><br>
        Foto    : <input type="file" name="foto"><br><br>
        <img src="images/<?php echo $mahasiswa['foto']; ?>" width="100"><br><br>
        <button type="submit" name="Update">Update</button>
    </form>
</body>
</html>
