<div class="container">
    <h2>Hasil Diagnosis</h2>

    <?php
    if (isset($_POST['gejala']) && !empty($_POST['gejala']) && is_array($_POST['gejala'])) {
        $selected_gejala = $_POST['gejala'];
        $cf_user_values = $_POST['cf_user'];

        // --- Tampilkan Gejala yang Dipilih Pengguna ---
        echo "<h4>Gejala yang Anda Pilih:</h4>";
        echo "<ul>";
        $gejala_list_query = "SELECT * FROM gejala WHERE id_gejala IN ('" . implode("','", $selected_gejala) . "')";
        $result_gejala_list = mysqli_query($koneksi, $gejala_list_query);
        $gejala_map = [];
        while($row = mysqli_fetch_assoc($result_gejala_list)) {
            $gejala_map[$row['id_gejala']] = $row['nama_gejala'];
        }

        foreach ($selected_gejala as $id_gejala) {
            $cf_user = (float) $cf_user_values[$id_gejala];
            if ($cf_user > 0) {
                 echo "<li>" . $gejala_map[$id_gejala] . " (Keyakinan Anda: " . ($cf_user * 100) . "%)</li>";
            }
        }
        echo "</ul><hr>";

        // --- Mulai Perhitungan Certainty Factor ---
        $cf_penyakit = [];

        // 1. Ambil semua penyakit
        $sql_penyakit = "SELECT * FROM penyakit";
        $result_penyakit = mysqli_query($koneksi, $sql_penyakit);

        while ($row_penyakit = mysqli_fetch_assoc($result_penyakit)) {
            $id_penyakit = $row_penyakit['id_penyakit'];
            $cf_gabungan = 0.0;
            $cf_old = 0.0;
            $i = 0;

            // 2. Ambil semua aturan untuk penyakit ini DAN gejala yang dipilih
            $sql_aturan = "SELECT * FROM aturan WHERE id_penyakit = '$id_penyakit' AND id_gejala IN ('" . implode("','", $selected_gejala) . "')";
            $result_aturan = mysqli_query($koneksi, $sql_aturan);

            while ($row_aturan = mysqli_fetch_assoc($result_aturan)) {
                $id_gejala_aturan = $row_aturan['id_gejala'];
                $cf_pakar = (float) $row_aturan['cf_pakar'];
                $cf_user = (float) $cf_user_values[$id_gejala_aturan];

                // Hitung CF(H,E) = CF(Rule) * CF(User)
                $cf_he = $cf_pakar * $cf_user;

                // Hitung CF Gabungan
                if ($i == 0) {
                    $cf_old = $cf_he;
                } else {
                    // Rumus CF Combine: CF1 + CF2 * (1 - CF1)
                    $cf_old = $cf_old + $cf_he * (1 - $cf_old);
                }
                $i++;
            }

            // Simpan hasil CF gabungan untuk penyakit ini
            if ($i > 0) { // Hanya simpan jika ada aturan yang cocok
                 $cf_penyakit[$id_penyakit] = $cf_old;
            }
        }

        // --- Tampilkan Hasil ---
        echo "<h4>Hasil Analisis Sistem:</h4>";

        if (empty($cf_penyakit)) {
            echo "<p>Tidak ditemukan penyakit yang cocok dengan kombinasi gejala yang Anda pilih.</p>";
        } else {
            // Urutkan penyakit berdasarkan nilai CF tertinggi
            arsort($cf_penyakit);

            // Ambil penyakit dengan CF tertinggi
            $id_penyakit_tertinggi = key($cf_penyakit);
            $nilai_cf_tertinggi = current($cf_penyakit);

            // Ambil detail penyakit dari database
            $sql_hasil = "SELECT * FROM penyakit WHERE id_penyakit = '$id_penyakit_tertinggi'";
            $result_hasil = mysqli_query($koneksi, $sql_hasil);
            $row_hasil = mysqli_fetch_assoc($result_hasil);

            echo "<p>Berdasarkan gejala yang Anda pilih, kemungkinan besar Anda menderita penyakit <strong>" . $row_hasil['nama_penyakit'] . "</strong>.</p>";
            echo "<p>Tingkat keyakinan sistem adalah <strong>" . round($nilai_cf_tertinggi * 100, 2) . "%</strong>.</p>";

            echo "<div class='recommendation'>";
            echo "<h5>Deskripsi Penyakit:</h5>";
            echo "<p>" . nl2br($row_hasil['deskripsi']) . "</p>";
            echo "<h5>Rekomendasi:</h5>";
            echo "<p>" . nl2br($row_hasil['rekomendasi']) . "</p>";
            echo "</div>";

            // Tampilkan kemungkinan penyakit lain jika ada
            if (count($cf_penyakit) > 1) {
                echo "<hr><h4>Kemungkinan Penyakit Lain:</h4>";
                echo "<ul>";
                // Hapus penyakit teratas dari array untuk iterasi
                array_shift($cf_penyakit);
                foreach ($cf_penyakit as $id_penyakit => $cf_value) {
                    $sql_lain = "SELECT nama_penyakit FROM penyakit WHERE id_penyakit = '$id_penyakit'";
                    $result_lain = mysqli_query($koneksi, $sql_lain);
                    $row_lain = mysqli_fetch_assoc($result_lain);
                    echo "<li>" . $row_lain['nama_penyakit'] . " (" . round($cf_value * 100, 2) . "%)</li>";
                }
                echo "</ul>";
            }
        }

    } else {
        echo "<p>Tidak ada gejala yang dipilih. Silakan kembali ke halaman konsultasi.</p>";
        echo '<a href="index.php?page=konsultasi" class="button">Mulai Konsultasi</a>';
    }
    ?>
    <br>
    <a href="index.php?page=konsultasi" class="button">Konsultasi Lagi</a>
</div>
