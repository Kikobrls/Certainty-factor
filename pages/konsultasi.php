<div class="container">
    <h2>Mulai Konsultasi</h2>
    <p>Pilih gejala yang Anda alami di bawah ini beserta tingkat keyakinan Anda.</p>

    <form action="index.php?page=hasil" method="post">
        <?php
        // Fetch symptoms from the database
        $sql_gejala = "SELECT * FROM gejala ORDER BY id_gejala";
        $result_gejala = mysqli_query($koneksi, $sql_gejala);

        $cf_user_options = [
            '0' => 'Tidak Tahu',
            '0.2' => 'Sedikit Yakin',
            '0.4' => 'Cukup Yakin',
            '0.6' => 'Yakin',
            '0.8' => 'Sangat Yakin',
            '1' => 'Pasti',
        ];

        if (mysqli_num_rows($result_gejala) > 0) {
            echo "<table>";
            echo "<tr><th>Pilih</th><th>Gejala</th><th>Tingkat Keyakinan</th></tr>";
            while ($row = mysqli_fetch_assoc($result_gejala)) {
                echo "<tr>";
                echo "<td><input type='checkbox' name='gejala[]' id='gejala_".$row['id_gejala']."' value='".$row['id_gejala']."'></td>";
                echo "<td><label for='gejala_".$row['id_gejala']."'>" . $row['id_gejala'] . " - " . $row['nama_gejala'] . "</label></td>";
                echo "<td>";
                // Add a hidden input to ensure the cf_user for this symptom is always submitted
                echo "<input type='hidden' name='cf_user_submitted[".$row['id_gejala']."]' value='1'>";
                echo "<select name='cf_user[".$row['id_gejala']."]' disabled>";
                foreach ($cf_user_options as $value => $label) {
                    echo "<option value='$value'>$label</option>";
                }
                echo "</select>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<br>";
            echo "<input type='submit' value='Lihat Hasil Diagnosis' class='button'>";
        } else {
            echo "<p>Belum ada data gejala di database.</p>";
        }
        ?>
    </form>
</div>

<script>
// Add a little JS to enable/disable the select dropdown when a checkbox is checked/unchecked
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('input[name="gejala[]"]');
    checkboxes.forEach(function (checkbox) {
        const select = checkbox.closest('tr').querySelector('select');
        // Initially disable all selects
        select.disabled = true;

        checkbox.addEventListener('change', function () {
            if (this.checked) {
                select.disabled = false;
                // Default to 'Cukup Yakin' (0.4) when checked
                select.value = '0.4';
            } else {
                select.disabled = true;
                select.value = '0'; // Reset to 'Tidak Tahu'
            }
        });
    });
});
</script>
