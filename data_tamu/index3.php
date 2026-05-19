<?php
    include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu</title>
    <link rel="stylesheet" href="../css/index3.css">
</head>
<body>
    <div class="container">
        <h1>Buku Tamu</h1>

        <a href="../user/data_user.php">keluar</a>
            
        <table>
            <tr>
                <th>id</th>
                <th>nama_tamu</th>
                <th>jumlah_tamu</th>
                <th>kehadiran</th>
                <th>Ucapan & Do'a</th>
            </tr>

            <?php
                $data = mysqli_query($conn, "SELECT * FROM data_tamu");
                while( $item = mysqli_fetch_array($data)) {
            ?>

            <tr>
                <td><?= $item['id']; ?></td>
                <td><?= $item['nama_tamu']; ?></td>
                <td><?= $item['jumlah_tamu']; ?></td>
                <td><?= $item['kehadiran']; ?></td>
                <td><?= $item['pesan']; ?></td>
            </tr>
            
            <?php
                }
            ?>

        </table>
    </div>
</body>
</html>