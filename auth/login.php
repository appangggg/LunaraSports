<?php
// Mulai sesi (Wajib ditaruh di paling atas)
session_start();

// Panggil koneksi (karena file ini di folder 'auth', kita mundur 1 langkah ke 'config')
include '../config/koneksi.php';

// Jika tombol masuk (btn_login) ditekan
if (isset($_POST['btn_login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Enkripsi password dengan MD5

    // Cocokkan dengan tabel admin
    $query = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username='$username' AND password='$password'");
    
    // Jika data ditemukan
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Buat ID Card (Session)
        $_SESSION['status_login'] = true;
        $_SESSION['id_admin']     = $data['id_admin'];
        $_SESSION['nama_admin']   = $data['nama_admin'];
        
        // Arahkan ke dashboard admin
        header("Location: ../admin/adminlapangan.php");
        exit;
    } else {
        // Jika salah, siapkan pesan error
        $error = "Email/Username atau Kata Sandi salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lunara Sports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body class="login-page">

    <div class="login-wrapper">
        <div class="login-header-bg">
            <a href="../index.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <div class="brand-logo">
                <img src="../assets/img/logo.jpeg" alt="Logo Lunara">
                <h1>Lunara Sports</h1>
            </div>
            <p>Silakan masuk ke panel admin</p>
        </div>

        <div class="login-body">
            
            <?php if(isset($error)): ?>
                <div style="background-color: #fde8e8; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div class="input-grup">
                    <label for="email">Email atau Username</label>
                    <div class="input-with-icon">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="text" id="email" name="username" placeholder="Masukkan username anda" required autocomplete="off">
                    </div>
                </div>

                <div class="input-grup">
                    <label for="password">Kata Sandi</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Ingat Saya</span>
                    </label>
                    <a href="lupa_password.php" class="forgot-password">Lupa Kata Sandi?</a>
                </div>

                <button type="submit" name="btn_login" class="btn-login">
                    Masuk <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </button>

            </form>

            <div class="login-footer">
                Belum punya akun? <a href="../auth/register.php">Daftar Sekarang</a>
            </div>
        </div>
    </div>

</body>
</html>