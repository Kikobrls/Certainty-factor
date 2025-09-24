<h3>Manajemen Penyakit</h3>
<a href="index.php?page=admin&action=penyakit_form" class="button">Tambah Penyakit Baru</a>
<br><br>
<table border="1">
    <thead>
        <tr>
            <th>ID Penyakit</th>
            <th>Nama Penyakit</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM penyakit ORDER BY id_penyakit";
        $result = mysqli_query($koneksi, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id_penyakit'] . "</td>";
            echo "<td>" . $row['nama_penyakit'] . "</td>";
            echo "<td>" . substr($row['deskripsi'], 0, 100) . "...</td>"; // Preview of description
            echo "<td>
                    <a href='index.php?page=admin&action=penyakit_form&id=" . $row['id_penyakit'] . "'>Edit</a> |
                    <a href='index.php?page=admin&action=penyakit_delete&id=" . $row['id_penyakit'] . "' onclick='return confirm(\"Menghapus penyakit juga akan menghapus semua aturan terkait. Lanjutkan?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
