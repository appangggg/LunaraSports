<?php
session_start();
include '../config/koneksi.php';

// CEK KEAMANAN: Jika tidak ada session email verifikasi, tendang kembali ke register
if (!isset($_SESSION['email_verifikasi'])) {
    header("Location: register.php");
    exit;
}

$email_verifikasi = $_SESSION['email_verifikasi'];
$sukses_verifikasi = false;

// JIKA TOMBOL VERIFIKASI DITEKAN
if (isset($_POST['btn_verifikasi'])) {
    $otp_input = $_POST['otp'];

    // 1. Cek apakah OTP yang dimasukkan cocok dengan database
    $query_cek = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE username = '$email_verifikasi' AND kode_otp = '$otp_input'");
    
    if (mysqli_num_rows($query_cek) > 0) {
        $data_admin = mysqli_fetch_assoc($query_cek);
        $id_admin_baru = $data_admin['id_admin'];

        // 2. OTP BENAR! Ubah status jadi 'Sudah' dan kosongkan kembali kode OTP-nya
        mysqli_query($conn, "UPDATE tbl_admin SET status_verifikasi = 'Sudah', kode_otp = NULL WHERE id_admin = '$id_admin_baru'");

        // 3. BUATKAN PROFIL VENUE DEFAULT UNTUK ADMIN INI
        // (Kita cek dulu biar tidak ter-double kalau misalnya dia iseng refresh halaman)
        $cek_profil = mysqli_query($conn, "SELECT * FROM tbl_profil_venue WHERE id_admin = '$id_admin_baru'");
        if (mysqli_num_rows($cek_profil) == 0) {
            $query_profil = "INSERT INTO tbl_profil_venue (id_admin, nama_venue, deskripsi, no_wa, instagram, alamat, link_maps, logo, jam_buka, jam_tutup, booking_online_aktif, wajib_dp) 
                             VALUES ('$id_admin_baru', 'Venue Baru', 'Deskripsi belum diatur.', '', '', '', '', 'logo.png', '08:00:00', '22:00:00', 1, 1)";
            mysqli_query($conn, $query_profil);
        }

        // Hapus session email agar tidak bisa kembali ke halaman ini
        unset($_SESSION['email_verifikasi']);
        $sukses_verifikasi = true;

    } else {
        $error = "Kode OTP salah atau tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Lunara Sports</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
    <style>
        /* Tambahan style khusus untuk input OTP biar keren */
        .input-otp {
            text-align: center;
            font-size: 24px !important;
            letter-spacing: 15px;
            font-weight: bold;
            padding: 15px !important;
        }
        .input-otp::placeholder {
            font-size: 16px;
            letter-spacing: normal;
            font-weight: normal;
        }
    </style>
</head>
<body class="login-page">

    <div class="login-wrapper">
        <div class="login-header-bg">
            <div class="brand-logo">
                <img src="../assets/img/logo.jpeg" alt="Logo Lunara">
                <h1>Verifikasi Email</h1>
            </div>
            <p>Satu langkah lagi untuk bergabung!</p>
        </div>

        <div class="login-body">
            
            <?php if ($sukses_verifikasi): ?>
                <div style="text-align: center; padding: 20px 0;">
                    <i class="fa-solid fa-circle-check" style="font-size: 60px; color: #00cc7d; margin-bottom: 15px;"></i>
                    <h3 style="color: #333; margin-bottom: 10px;">Verifikasi Berhasil!</h3>
                    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Akun Anda sudah aktif dan Profil Venue telah disiapkan. Silakan masuk ke Dashboard Anda.</p>
                    <a href="login.php" class="btn-login" style="display: block; text-decoration: none; text-align: center;">
                        Lanjut ke Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>
                </div>

            <?php else: ?>
                <div style="text-align: center; margin-bottom: 20px; color: #666; font-size: 14px;">
                    Kami telah mengirimkan 6 digit kode OTP ke email:<br>
                    <strong style="color: #333; font-size: 16px;"><?= htmlspecialchars($email_verifikasi) ?></strong>
                </div>

                <?php if(isset($error)): ?>
                    <div style="background-color: #fde8e8; color: red; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="input-grup">
                        <label for="otp" style="text-align: center; display: block;">Masukkan Kode OTP</label>
                        <input type="text" id="otp" name="otp" class="input-otp" maxlength="6" placeholder="------" required autocomplete="off" autofocus>
                    </div>

                    <button type="submit" name="btn_verifikasi" class="btn-login" style="margin-top: 15px;">
                        Verifikasi Akun <i class="fa-solid fa-check-circle"></i>
                    </button>
                </form>

                <div class="login-footer">
                    Salah ketik email? <a href="register.php">Daftar ulang</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>