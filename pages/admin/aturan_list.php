<h3>Manajemen Aturan (Basis Pengetahuan)</h3>
<a href="index.php?page=admin&action=aturan_form" class="button">Tambah Aturan Baru</a>
<br><br>
<table border="1">
    <thead>
        <tr>
            <th>ID Aturan</th>
            <th>Penyakit</th>
            <th>Gejala</th>
            <th>CF Pakar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT aturan.id_aturan, penyakit.nama_penyakit, gejala.nama_gejala, aturan.cf_pakar
                  FROM aturan
                  JOIN penyakit ON aturan.id_penyakit = penyakit.id_penyakit
                  JOIN gejala ON aturan.id_gejala = gejala.id_gejala
                  ORDER BY aturan.id_penyakit, aturan.id_gejala";
        $result = mysqli_query($koneksi, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id_aturan'] . "</td>";
            echo "<td>" . $row['nama_penyakit'] . "</td>";
            echo "<td>" . $row['nama_gejala'] . "</td>";
            echo "<td>" . $row['cf_pakar'] . "</td>";
            echo "<td>
                    <a href='index.php?page=admin&action=aturan_form&id=" . $row['id_aturan'] . "'>Edit</a> |
                    <a href='index.php?page=admin&action=aturan_delete&id=" . $row['id_aturan'] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus aturan ini?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
