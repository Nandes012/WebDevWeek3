<?php
include "Connection.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // hapus data
    $sql = "DELETE FROM mahasiswa WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // kembali ke daftar
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
