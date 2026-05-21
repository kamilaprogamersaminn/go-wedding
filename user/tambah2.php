<?php
    include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    <link rel="stylesheet" href="../css/tambahus.css">
</head>
<body>
    <div class="container">
            <h1>Tambah Data</h1>
            <form method="post">
                nama :<input type="text" name='nama'><br><br>
                email :<input type="text" name='email'><br><br>
                password :<input type="password" name='password'><br><br>

                <button type="submit" name="simpan">simpan</button>
            </form>
    

            <?php
            if(isset($_POST['simpan'])){
                mysqli_query($conn, "INSERT INTO data_user (nama, email, password) VALUES (
                '$_POST[nama]',
                '$_POST[email]',
                '$_POST[password]'
                )");

                header("location: data_user.php");
            }
            ?>
    </div>
</body>
</html>