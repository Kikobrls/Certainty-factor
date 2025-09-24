<?php
if (isset($_GET['id'])) {
    $id_penyakit = $_GET['id'];

    // The foreign key constraint with ON DELETE CASCADE will handle deleting the rules automatically.
    // So, we only need to delete the disease.
    $query_delete_penyakit = "DELETE FROM penyakit WHERE id_penyakit = '$id_penyakit'";

    if (mysqli_query($koneksi, $query_delete_penyakit)) {
        echo "<script>alert('Data penyakit dan aturan terkait berhasil dihapus.'); window.location.href='index.php?page=admin&action=penyakit';</script>";
    } else {
        echo "<script>alert('Error menghapus penyakit: " . mysqli_error($koneksi) . "'); window.location.href='index.php?page=admin&action=penyakit';</script>";
    }
} else {
    // Redirect if no ID is provided
    header("Location: index.php?page=admin&action=penyakit");
    exit;
}
?>
