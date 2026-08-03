<?php
session_start();
include 'koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username_email = mysqli_real_escape_string($conn, $_POST['username_email']);
    $password = $_POST['password'];

    // Query untuk memeriksa username atau email
    $query = "SELECT * FROM users WHERE username = '$username_email' OR email = '$username_email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang di-hash
        if ($password === $row['password']) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $row['username'];

    echo "
    <script>
        alert('Login berhasil!');
        window.location.href='admin.php';
    </script>";
    exit;
}
}
}
?>
<?php

if (isset($_SESSION['logout_success'])) {
    echo "<script>alert('Berhasil logout');</script>";
    unset($_SESSION['logout_success']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WebsiteDesa</title>
    <!-- FontAwesome untuk ikon pada input -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sisi Kiri (Putih) */
        .left-side {
            flex: 1;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .left-side img {
            max-width: 150px;
            margin-bottom: 20px;
        }

        .left-side h1 {
            color: #3b2a82;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .left-side p {
            color: #3b2a82;
            font-size: 14px;
            font-weight: 600;
        }

        /* Sisi Kanan (Biru) */
        .right-side {
            flex: 1;
            background-color: #1565c0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        /* Kotak Login */
        .login-box {
            background-color: #f1f5f9;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            text-align: center;
        }

        .login-box h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            border-bottom: 1px solid #ccc;
            display: flex;
            align-items: center;
        }

        .input-group i {
            color: #666;
            margin-right: 10px;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            border: none;
            background: transparent;
            padding: 10px 0;
            font-size: 14px;
            outline: none;
            color: #333;
        }

        .input-group input::placeholder {
            color: #aaa;
        }

        .input-group .toggle-password {
            position: absolute;
            right: 0;
            cursor: pointer;
            color: #00bcd4;
            font-size: 14px;
        }

        /* Placeholder untuk reCAPTCHA */
        .captcha-container {
            background: #fff;
            border: 1px solid #d3d3d3;
            border-radius: 3px;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            height: 74px;
        }
        
        .captcha-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .captcha-left input {
            width: 24px;
            height: 24px;
            cursor: pointer;
        }
        
        .captcha-left label {
            font-size: 14px;
            color: #000;
        }

        .captcha-right {
            text-align: center;
            font-size: 10px;
            color: #555;
        }
        
        .captcha-right i {
            font-size: 24px;
            color: #1a73e8;
            display: block;
            margin-bottom: 2px;
        }

        .btn-login {
            width: 100%;
            background-color: #64b5f6;
            color: white;
            border: none;
            padding: 12px;
            font-size: 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-login:hover {
            background-color: #42a5f5;
        }

        .error-msg {
            color: #d32f2f;
            font-size: 13px;
            margin-bottom: 15px;
            text-align: left;
        }

        /* Footer Kanan */
        .footer-text {
            position: absolute;
            bottom: 20px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 11px;
            text-align: center;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
                overflow: auto;
            }
            .left-side, .right-side {
                flex: none;
                width: 100%;
                height: auto;
                padding: 40px 20px;
            }
            .footer-text {
                position: static;
                margin-top: 40px;
            }
        }
    </style>
</head>

<body>

    
    <div class="left-side">
        
        <img src="images\logo.png" alt="Logo DISKOMINFOTIK">
        <a href="index.php" style="text-decoration: none;"><h1 style="color: #1565c0;">🡨 Dashboard</h1></a>
        
    </div>

    <div class="right-side">
        <div class="login-box">
            <h2>WebsiteDesa</h2>
            
            <?php if(!empty($error)): ?>
                <div class="error-msg"><?= $error; ?></div>
            <?php endif; ?>
            
            <form action="" method="POST">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username_email" placeholder="Akun ID atau Email" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Kata Sandi" required>
                    <i class="fas fa-eye-slash toggle-password" onclick="togglePass()"></i>
                </div>

                

                <button type="submit" name="login" class="btn-login">Login</button>
            </form>
        </div>

        <div class="footer-text">
            <p>WebsiteDesa ver-2.0</p>
            
        </div>
    </div>

    <script>
        // Fungsi untuk melihat/menyembunyikan password
        function togglePass() {
            var x = document.getElementById("password");
            var icon = document.querySelector(".toggle-password");
            if (x.type === "password") {
                x.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                x.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>