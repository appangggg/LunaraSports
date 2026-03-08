<?php
session_start();
include '../config/koneksi.php';

// Pastikan user berasal dari halaman lupa_password.php
if (!isset($_SESSION['email_reset'])) {
    header("Location: lupa_password.php");
    exit;
}

$email_reset = $_SESSION['email_reset'];
$sukses_reset = false;

if (isset($_POST['btn_reset'])) {
    $otp_input = $_POST['otp'];
    $password_baru = md5($_POST['password_baru']); // Giling password baru pakai MD5

    // Cek kecocokan OTP di database
    $cek_otp = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username = '$email_reset' AND kode_otp = '$otp_input'");
    
    if (mysqli_num_rows($cek_otp) > 0) {
        // Jika OTP benar, UPDATE password baru & KOSONGKAN kode OTP
        mysqli_query($conn, "UPDATE tbl_admin SET password = '$password_baru', kode_otp = NULL WHERE username = '$email_reset'");
        
        unset($_SESSION['email_reset']); // Bersihkan session
        $sukses_reset = true;
    } else {
        $error = "Kode OTP salah! Silakan periksa kembali email Anda.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sandi Baru - Lunara Sports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-header-bg">
            <div class="brand-logo">
                <i class="fa-solid fa-shield-halved" style="font-size: 40px; color: white; margin-bottom: 10px;"></i>
                <h1>Buat Sandi Baru</h1>
            </div>
            <p>Amankan kembali akun Anda.</p>
        </div>

        <div class="login-body">
            <?php if($sukses_reset): ?>
                <div style="text-align: center; padding: 20px 0;">
                    <i class="fa-solid fa-circle-check" style="font-size: 60px; color: #00cc7d; margin-bottom: 15px;"></i>
                    <h3 style="color: #333; margin-bottom: 10px;">Sandi Berhasil Diubah!</h3>
                    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Kata sandi Anda telah diperbarui. Silakan login menggunakan sandi yang baru.</p>
                    <a href="login.php" class="btn-login" style="display: block; text-decoration: none; text-align: center;">
                        Lanjut ke Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-bottom: 20px; color: #666; font-size: 14px;">
                    Kode OTP telah dikirim ke:<br>
                    <strong style="color: #333; font-size: 16px;"><?= htmlspecialchars($email_reset) ?></strong>
                </div>

                <?php if(isset($error)): ?>
                    <div style="background-color: #fde8e8; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="input-grup">
                        <label for="otp">Kode OTP (6 Angka)</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-key"></i>
                            <input type="text" id="otp" name="otp" maxlength="6" placeholder="Masukkan 6 angka" required autocomplete="off">
                        </div>
                    </div>

                    <div class="input-grup">
                        <label for="password_baru">Kata Sandi Baru</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="password_baru" name="password_baru" placeholder="Minimal 6 karakter" required>
                        </div>
                    </div>

                    <button type="submit" name="btn_reset" class="btn-login" style="margin-top: 15px;">
                        Simpan Sandi Baru <i class="fa-solid fa-floppy-disk"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>