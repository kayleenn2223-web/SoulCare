<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengecekan Lingkungan Server</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .status { padding: 5px 10px; border-radius: 5px; color: white; }
        .ok { background-color: #28a745; }
        .error { background-color: #dc3545; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Pengecekan Lingkungan Server</h1>

    <table>
        <tr>
            <th>Pengecekan</th>
            <th>Status</th>
            <th>Keterangan</th>
        </tr>
        <tr>
            <td>Versi PHP</td>
            <td><span class="status ok"><?php echo phpversion(); ?></span></td>
            <td>Versi PHP yang sedang berjalan.</td>
        </tr>
        <tr>
            <td>Ekstensi MySQLi</td>
            <td>
                <?php if (extension_loaded('mysqli')) : ?>
                    <span class="status ok">Aktif</span>
                <?php else : ?>
                    <span class="status error">Tidak Aktif</span>
                <?php endif; ?>
            </td>
            <td>Dibutuhkan untuk koneksi ke database MySQL.</td>
        </tr>
        <tr>
            <td>Ekstensi cURL</td>
            <td>
                <?php if (extension_loaded('curl')) : ?>
                    <span class="status ok">Aktif</span>
                <?php else : ?>
                    <span class="status error">Tidak Aktif</span>
                <?php endif; ?>
            </td>
            <td>Dibutuhkan untuk menghubungi API dari OpenRouter.ai.</td>
        </tr>
        <tr>
            <td>Koneksi Database</td>
            <td>
                <?php
                // Menggunakan @ untuk menekan output error HTML standar
                @require_once "config.php"; 
                if ($conn && !$conn->connect_error) : ?>
                    <span class="status ok">Berhasil</span>
                <?php else : ?>
                    <span class="status error">Gagal</span>
                <?php endif; ?>
            </td>
            <td>
                <?php
                if ($conn && !$conn->connect_error) {
                    echo "Berhasil terhubung ke database '<b>" . DB_NAME . "</b>'.";
                } else {
                    echo "Gagal terhubung ke database. Error: <br><b>" . ($conn->connect_error ?? 'Variabel $conn tidak terdefinisi. Cek `config.php` atau ekstensi mysqli.') . "</b>";
                }
                ?>
            </td>
        </tr>
    </table>

</body>
</html>
