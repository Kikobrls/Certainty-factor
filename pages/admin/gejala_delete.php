<?php
if (isset($_GET['id'])) {
    $id_gejala = $_GET['id'];

    // First, delete related rules to avoid foreign key constraint errors
    $query_delete_rules = "DELETE FROM aturan WHERE id_gejala = '$id_gejala'";
    if (!mysqli_query($koneksi, $query_delete_rules)) {
        echo "<script>alert('Error menghapus aturan terkait: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=admin&action=gejala';</script>";
        exit;
    }

    // Now, delete the symptom
    $query_delete_gejala = "DELETE FROM gejala WHERE id_gejala = '$id_gejala'";
    if (mysqli_query($koneksi, $query_delete_gejala)) {
        echo "<script>alert('Data gejala berhasil dihapus.'); window.location.href='index.php?page=admin&action=gejala';</script>";
    } else {
        echo "<script>alert('Error menghapus gejala: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=admin&action=gejala';</script>";
    }
} else {
    // Redirect if no ID is provided
    header("Location: index.php?page=admin&action=gejala");
    exit;
}
?>
