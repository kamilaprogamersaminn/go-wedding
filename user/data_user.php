<?php
     include '../koneksi.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User</title>
   <link rel="stylesheet" href="../css/user.css">
</head>
<body>

     <div class="container">

            <h1>DATA ADMIN</h1><br><br>

            <div class="navbar">
                <div class="menu">
                    <a href="../index.php">Undangan</a>
                    <a href="../data_tamu/index3.php">Buku tamu</a>
                </div>
            </div><br><br>

            
            
                <div class="action-buttons">
                    <a href="../login.php" class="btn-logout">↩ Keluar</a> 
                    <a href="tambah2.php" class="btn-tambah">+ Tambah</a>
                </div>
            
            <table>
                <tr>
                    <th>id</th>
                    <th>nama</th>
                    <th>email</th>
                    <th>password</th>
                    <th>memperbarui</th>
                </tr>


                <?php
                    $data = mysqli_query($conn, "SELECT * FROM data_user");
                    while( $item = mysqli_fetch_array($data)) {
                ?>

                <tr>
                    <td><?= $item['id']; ?></td>
                    <td><?= $item['nama']; ?></td>
                    <td><?= $item['email']; ?></td>
                    <td>........</td>
                    <td>
                        <a href="edit2.php?id=<?= $item['id']; ?>">Edit</a>
                        <a href="hapus2.php?id=<?= $item['id']; ?>">Hapus</a>
                    </td>
                </tr>

                <?php
                        }
                ?>
            </table>
    </div>
</body>
</html>