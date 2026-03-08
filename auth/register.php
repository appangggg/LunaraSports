<?php
session_start();
include '../config/koneksi.php';

// Panggil file PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/Exception.php';
require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';

if (isset($_POST['btn_register'])) {
    $nama_admin = $_POST['nama_admin'];
    $username   = $_POST['username']; 
    $password   = md5($_POST['password']);

    // Cek apakah email sudah terdaftar
    $cek_username = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_username) > 0) {
        $error = "Email sudah terdaftar! Gunakan email lain.";
    } else {
        // 1. BUAT KODE OTP 6 ANGKA ACAK
        $otp = rand(100000, 999999);

        // 2. SIMPAN KE DATABASE (Status masih 'Belum' verifikasi)
        $query_admin = "INSERT INTO tbl_admin (nama_admin, username, password, kode_otp, status_verifikasi) 
                        VALUES ('$nama_admin', '$username', '$password', '$otp', 'Belum')";
        
        if (mysqli_query($conn, $query_admin)) {
            
            // 3. PROSES KIRIM EMAIL OTP
            $mail = new PHPMailer(true);

            try {
                // Konfigurasi Server Gmail
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                
                // === UBAH INI DENGAN EMAIL & PASSWORD APLIKASI GMAIL-MU ===
                $mail->Username   = 'asyfararifin909@gmail.com'; 
                $mail->Password   = 'dlet hmnq qrov igpe';    
                // ==========================================================

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                // Pengirim dan Penerima
                $mail->setFrom('emailkamu@gmail.com', 'Admin Lunara Sports');
                $mail->addAddress($username, $nama_admin); // Kirim ke email pendaftar

                // Isi Email
                $mail->isHTML(true);
                $mail->Subject = 'Kode Verifikasi OTP - Lunara Sports';
                $mail->Body    = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <h2 style='color: #00cc7d; text-align: center;'>Verifikasi Akun Lunara Sports</h2>
                    <p>Halo <b>$nama_admin</b>,</p>
                    <p>Terima kasih telah mendaftar. Masukkan 6 digit kode OTP berikut untuk mengaktifkan akun Anda:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <span style='font-size: 32px; font-weight: bold; background-color: #f4f7f6; padding: 15px 30px; border-radius: 8px; letter-spacing: 5px; color: #333;'>$otp</span>
                    </div>
                    <p style='color: red; font-size: 12px; text-align: center;'>*Jangan berikan kode ini kepada siapapun!</p>
                </div>";

                $mail->send();
                
                // Jika sukses terkirim ke email, arahkan ke halaman verifikasi
                $_SESSION['email_verifikasi'] = $username;
                header("Location: verifikasi.php");
                exit;

            } catch (Exception $e) {
                // JIKA EMAIL GAGAL DIKIRIM (TIDAK ADA INTERNET / PASSWORD GMAIL SALAH)
                // Hapus kembali data dari database agar tidak nyangkut!
                mysqli_query($conn, "DELETE FROM tbl_admin WHERE username = '$username'");
                
                $error = "Gagal mengirim kode OTP ke email. Pastikan koneksi internet aktif dan pengaturan Gmail sudah benar.";
            }

        } else {
            $error = "Terjadi kesalahan sistem: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra - Lunara Sports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body class="login-page">

    <div class="login-wrapper">
        <div class="login-header-bg">
            <a href="../index.php" class="back-home"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <div class="brand-logo">
                <img src="../assets/img/logo.jpeg" alt="Logo Lunara">
                <h1>Lunara Sports Mitra</h1>
            </div>
            <p>Daftarkan venue olahraga Anda sekarang!</p>
        </div>

        <div class="login-body">
            <?php if(isset($error)): ?>
                <div style="background-color: #fde8e8; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-grup">
                    <label for="nama_admin">Nama Anda / Penanggung Jawab</label>
                    <div class="input-with-icon">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" id="nama_admin" name="nama_admin" placeholder="Masukkan nama anda" required>
                    </div>
                </div>

                <div class="input-grup">
                    <label for="email">Email Aktif (Menerima OTP)</label>
                    <div class="input-with-icon">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" id="email" name="username" placeholder="Pastikan email aktif!" required autocomplete="off">
                    </div>
                </div>

                <div class="input-grup">
                    <label for="password">Kata Sandi</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Buat kata sandi" required>
                    </div>
                </div>

                <button type="submit" name="btn_register" class="btn-login" style="margin-top: 15px;">
                    Daftar & Kirim OTP <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

            <div class="login-footer">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </div>
    </div>
</body>
</html>