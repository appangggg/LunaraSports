<?php
session_start();
include '../config/koneksi.php';

// Panggil PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/Exception.php';
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';

if (isset($_POST['btn_lupa'])) {
    $email = $_POST['email'];

    // Cek apakah email terdaftar di database
    $cek_email = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username = '$email'");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $data_admin = mysqli_fetch_assoc($cek_email);
        $nama_admin = $data_admin['nama_admin'];
        
        // 1. BUAT KODE OTP RESET (6 Angka)
        $otp_reset = rand(100000, 999999);

        // 2. Simpan OTP ke database
        mysqli_query($conn, "UPDATE tbl_admin SET kode_otp = '$otp_reset' WHERE username = '$email'");

        // 3. KIRIM EMAIL OTP
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            
            // === ISI DENGAN EMAIL DAN SANDI APLIKASI (16 HURUF) MILIKMU ===
            $mail->Username   = 'asyfararifin909@gmail.com'; 
            $mail->Password   = 'dlet hmnq qrov igpe'; 
            // ==============================================================

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('asyfararifin909@gmail.com', 'Admin Lunara Sports');
            $mail->addAddress($email, $nama_admin);

            $mail->isHTML(true);
            $mail->Subject = 'Reset Kata Sandi - Lunara Sports';
            $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #00cc7d; text-align: center;'>Reset Kata Sandi Anda</h2>
                <p>Halo <b>$nama_admin</b>,</p>
                <p>Kami menerima permintaan untuk mereset kata sandi akun Lunara Sports Anda. Masukkan 6 digit kode OTP berikut untuk membuat kata sandi baru:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <span style='font-size: 32px; font-weight: bold; background-color: #fde8e8; padding: 15px 30px; border-radius: 8px; letter-spacing: 5px; color: #333;'>$otp_reset</span>
                </div>
                <p style='color: red; font-size: 12px; text-align: center;'>*Jika Anda tidak meminta reset sandi, abaikan email ini.</p>
            </div>";

            $mail->send();
            
            // Simpan email ke session dan arahkan ke halaman input password baru
            $_SESSION['email_reset'] = $email;
            header("Location: reset_password.php");
            exit;

        } catch (Exception $e) {
            $error = "Gagal mengirim email. Pastikan koneksi internet stabil.";
        }
    } else {
        $error = "Email tidak ditemukan! Pastikan Anda memasukkan email yang benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Lunara Sports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-header-bg">
            <a href="login.php" class="back-home"><i class="fa-solid fa-arrow-left"></i> Kembali Login</a>
            <div class="brand-logo">
                <i class="fa-solid fa-unlock-keyhole" style="font-size: 40px; color: white; margin-bottom: 10px;"></i>
                <h1>Lupa Sandi?</h1>
            </div>
            <p>Masukkan email Anda untuk menerima kode reset.</p>
        </div>

        <div class="login-body">
            <?php if(isset($error)): ?>
                <div style="background-color: #fde8e8; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-grup">
                    <label for="email">Email Akun Anda</label>
                    <div class="input-with-icon">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                    </div>
                </div>
                <button type="submit" name="btn_lupa" class="btn-login" style="margin-top: 15px;">
                    Kirim Kode OTP <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</body>
</html>