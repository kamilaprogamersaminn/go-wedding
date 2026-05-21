<?php 
    include 'koneksi.php';
    session_start();

    $error = "";

    if($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $query = mysqli_query($conn, "SELECT * FROM data_user WHERE email='$email'");
        $user  = mysqli_fetch_assoc($query);

        if ($user) {

            if ($password == $user['password']) {

                $_SESSION['user'] = $user['nama'];
                $_SESSION['id']   = $user['id'];

                header("Location: user/data_user.php");
                exit;

            } else {
                $error = "Password salah!";
            }

        } else {
            $error = "Email tidak ditemukan!";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
   
</head>
<body>
    <div class="container">

            <h1 class="judul">
                /LOGIN ADMIN/
            </h1>

            
            <?php if ($error): ?>
                <div class="error">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                    <div class="kata">
                        <label>Email</label>

                        <input 
                            type="email"
                            name="email"
                            placeholder="example@mail.com"
                            required
                        >
                    </div>

                    <div class="kata">
                        <label>Password</label>

                        <input 
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-login-wedding">
                        <span class="icon"></span> LOGIN
                    </button>
            </form>
    </div>
</body>
</html>