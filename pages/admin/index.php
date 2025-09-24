<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Selamat datang di halaman admin. Di sini Anda dapat mengelola basis pengetahuan sistem pakar.</p>

    <div class="admin-menu">
        <a href="index.php?page=admin&action=gejala" class="button">Kelola Gejala</a>
        <a href="index.php?page=admin&action=penyakit" class="button">Kelola Penyakit</a>
        <a href="index.php?page=admin&action=aturan" class="button">Kelola Aturan (Rules)</a>
    </div>
    <hr>

    <?php
    // Simple router for admin pages
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    // Ensure the included files are within the 'admin' directory
    $allowed_actions = [
        'gejala',
        'penyakit',
        'aturan',
        'gejala_form',
        'penyakit_form',
        'aturan_form',
        'gejala_delete',
        'penyakit_delete',
        'aturan_delete'
    ];

    if (in_array($action, $allowed_actions)) {
        // Construct the file path safely
        $file_path = __DIR__ . '/' . $action . '.php';
        if (file_exists($file_path)) {
            include $file_path;
        } else {
            // Default to the list view if a specific action file doesn't exist
            $list_file = __DIR__ . '/' . explode('_', $action)[0] . '_list.php';
            if(file_exists($list_file)) {
                 include $list_file;
            } else {
                 echo "<p>Pilih salah satu menu di atas untuk memulai.</p>";
            }
        }
    } else {
        echo "<p>Pilih salah satu menu di atas untuk memulai.</p>";
    }
    ?>
</div>

<style>
.admin-menu a {
    margin-right: 10px;
    margin-bottom: 10px;
}
</style>
