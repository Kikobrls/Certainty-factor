<?php
// Initialize variables
$id_aturan = '';
$id_penyakit = '';
$id_gejala = '';
$cf_pakar = 0.0;
$is_edit = false;

// Fetch diseases and symptoms for dropdowns
$penyakit_list = mysqli_query($koneksi, "SELECT * FROM penyakit ORDER BY nama_penyakit");
$gejala_list = mysqli_query($koneksi, "SELECT * FROM gejala ORDER BY nama_gejala");

// Check if this is an edit request
if (isset($_GET['id'])) {
    $id_aturan = $_GET['id'];
    $query = "SELECT * FROM aturan WHERE id_aturan = '$id_aturan'";
    $result = mysqli_query($koneksi, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $id_penyakit = $row['id_penyakit'];
        $id_gejala = $row['id_gejala'];
        $cf_pakar = $row['cf_pakar'];
        $is_edit = true;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_penyakit_post = $_POST['id_penyakit'];
    $id_gejala_post = $_POST['id_gejala'];
    $cf_pakar_post = (float)$_POST['cf_pakar'];

    if ($is_edit) {
        // Update existing record
        $query = "UPDATE aturan SET id_penyakit = '$id_penyakit_post', id_gejala = '$id_gejala_post', cf_pakar = '$cf_pakar_post' WHERE id_aturan = '$id_aturan'";
    } else {
        // Insert new record
        $query = "INSERT INTO aturan (id_penyakit, id_gejala, cf_pakar) VALUES ('$id_penyakit_post', '$id_gejala_post', '$cf_pakar_post')";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data aturan berhasil disimpan!'); window.location.href='index.php?page=admin&action=aturan';</script>";
    } else {
        // Check for duplicate entry
        if(mysqli_errno($koneksi) == 1062) {
             echo "<script>alert('Error: Aturan untuk kombinasi Penyakit dan Gejala ini sudah ada.');</script>";
        } else {
             echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

// Add a unique constraint to the 'aturan' table to prevent duplicate rules
$alter_table_sql = "ALTER TABLE `aturan` ADD UNIQUE `unique_rule`(`id_penyakit`, `id_gejala`)";
@mysqli_query($koneksi, $alter_table_sql);

?>

<h3><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Aturan</h3>
<form method="POST" action="">
    <label for="id_penyakit">Penyakit:</label><br>
    <select id="id_penyakit" name="id_penyakit" required>
        <option value="">-- Pilih Penyakit --</option>
        <?php while ($row = mysqli_fetch_assoc($penyakit_list)) {
            $selected = ($row['id_penyakit'] == $id_penyakit) ? 'selected' : '';
            echo "<option value='" . $row['id_penyakit'] . "' $selected>" . $row['nama_penyakit'] . "</option>";
        } ?>
    </select>
    <br><br>

    <label for="id_gejala">Gejala:</label><br>
    <select id="id_gejala" name="id_gejala" required>
        <option value="">-- Pilih Gejala --</option>
        <?php while ($row = mysqli_fetch_assoc($gejala_list)) {
            $selected = ($row['id_gejala'] == $id_gejala) ? 'selected' : '';
            echo "<option value='" . $row['id_gejala'] . "' $selected>" . $row['nama_gejala'] . "</option>";
        } ?>
    </select>
    <br><br>

    <label for="cf_pakar">Nilai CF Pakar:</label><br>
    <input type="number" step="0.01" min="0" max="1" id="cf_pakar" name="cf_pakar" value="<?php echo $cf_pakar; ?>" required>
    <small>Nilai antara 0 dan 1 (contoh: 0.8)</small>
    <br><br>

    <input type="submit" value="Simpan" class="button">
    <a href="index.php?page=admin&action=aturan" class="button">Batal</a>
</form>
