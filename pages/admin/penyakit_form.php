<?php
// Initialize variables
$id_penyakit = '';
$nama_penyakit = '';
$deskripsi = '';
$rekomendasi = '';
$is_edit = false;

// Check if this is an edit request
if (isset($_GET['id'])) {
    $id_penyakit = $_GET['id'];
    $query = "SELECT * FROM penyakit WHERE id_penyakit = '$id_penyakit'";
    $result = mysqli_query($koneksi, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $nama_penyakit = $row['nama_penyakit'];
        $deskripsi = $row['deskripsi'];
        $rekomendasi = $row['rekomendasi'];
        $is_edit = true;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_penyakit_post = $_POST['id_penyakit'];
    $nama_penyakit_post = $_POST['nama_penyakit'];
    $deskripsi_post = $_POST['deskripsi'];
    $rekomendasi_post = $_POST['rekomendasi'];

    if ($is_edit) {
        // Update existing record
        $query = "UPDATE penyakit SET nama_penyakit = '$nama_penyakit_post', deskripsi = '$deskripsi_post', rekomendasi = '$rekomendasi_post' WHERE id_penyakit = '$id_penyakit_post'";
    } else {
        // Insert new record
        $query = "INSERT INTO penyakit (id_penyakit, nama_penyakit, deskripsi, rekomendasi) VALUES ('$id_penyakit_post', '$nama_penyakit_post', '$deskripsi_post', '$rekomendasi_post')";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php?page=admin&action=penyakit';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<h3><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Penyakit</h3>
<form method="POST" action="">
    <label for="id_penyakit">ID Penyakit:</label><br>
    <input type="text" id="id_penyakit" name="id_penyakit" value="<?php echo $id_penyakit; ?>" <?php echo $is_edit ? 'readonly' : 'required'; ?>>
    <small>Contoh: P01, P02, dst.</small>
    <br><br>

    <label for="nama_penyakit">Nama Penyakit:</label><br>
    <input type="text" id="nama_penyakit" name="nama_penyakit" value="<?php echo $nama_penyakit; ?>" required size="50">
    <br><br>

    <label for="deskripsi">Deskripsi:</label><br>
    <textarea id="deskripsi" name="deskripsi" rows="5" cols="80" required><?php echo $deskripsi; ?></textarea>
    <br><br>

    <label for="rekomendasi">Rekomendasi:</label><br>
    <textarea id="rekomendasi" name="rekomendasi" rows="5" cols="80" required><?php echo $rekomendasi; ?></textarea>
    <br><br>

    <input type="submit" value="Simpan" class="button">
    <a href="index.php?page=admin&action=penyakit" class="button">Batal</a>
</form>
