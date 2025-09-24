<h3>Manajemen Gejala</h3>
<a href="index.php?page=admin&action=gejala_form" class="button">Tambah Gejala Baru</a>
<br><br>
<table border="1">
    <thead>
        <tr>
            <th>ID Gejala</th>
            <th>Nama Gejala</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM gejala ORDER BY id_gejala";
        $result = mysqli_query($koneksi, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['id_gejala'] . "</td>";
            echo "<td>" . $row['nama_gejala'] . "</td>";
            echo "<td>
                    <a href='index.php?page=admin&action=gejala_form&id=" . $row['id_gejala'] . "'>Edit</a> |
                    <a href='index.php?page=admin&action=gejala_delete&id=" . $row['id_gejala'] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
