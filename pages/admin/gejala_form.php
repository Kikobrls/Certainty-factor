<?php
// Initialize variables
$id_gejala = '';
$nama_gejala = '';
$is_edit = false;

// Check if this is an edit request
if (isset($_GET['id'])) {
    $id_gejala = $_GET['id'];
    $query = "SELECT * FROM gejala WHERE id_gejala = '$id_gejala'";
    $result = mysqli_query($koneksi, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $nama_gejala = $row['nama_gejala'];
        $is_edit = true;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_gejala_post = $_POST['id_gejala'];
    $nama_gejala_post = $_POST['nama_gejala'];

    if ($is_edit) {
        // Update existing record
        $query = "UPDATE gejala SET nama_gejala = '$nama_gejala_post' WHERE id_gejala = '$id_gejala_post'";
    } else {
        // Insert new record
        $query = "INSERT INTO gejala (id_gejala, nama_gejala) VALUES ('$id_gejala_post', '$nama_gejala_post')";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php?page=admin&action=gejala';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<h3><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Gejala</h3>
<form method="POST" action="">
    <label for="id_gejala">ID Gejala:</label><br>
    <input type="text" id="id_gejala" name="id_gejala" value="<?php echo $id_gejala; ?>" <?php echo $is_edit ? 'readonly' : 'required'; ?>>
    <small>Contoh: G01, G02, dst.</small>
    <br><br>

    <label for="nama_gejala">Nama Gejala:</label><br>
    <input type="text" id="nama_gejala" name="nama_gejala" value="<?php echo $nama_gejala; ?>" required size="50">
    <br><br>

    <input type="submit" value="Simpan" class="button">
    <a href="index.php?page=admin&action=gejala" class="button">Batal</a>
</form>
