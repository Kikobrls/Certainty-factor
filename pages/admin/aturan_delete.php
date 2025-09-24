<?php
if (isset($_GET['id'])) {
    $id_aturan = $_GET['id'];

    $query = "DELETE FROM aturan WHERE id_aturan = '$id_aturan'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data aturan berhasil dihapus.'); window.location.href='index.php?page=admin&action=aturan';</script>";
    } else {
        echo "<script>alert('Error menghapus aturan: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=admin&action=aturan';</script>";
    }
} else {
    // Redirect if no ID is provided
    header("Location: index.php?page=admin&action=aturan");
    exit;
}
?>
