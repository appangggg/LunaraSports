<?php
session_start();
if (!isset($_SESSION['status_login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$id_admin = $_SESSION['id_admin'];

// Ambil data profil venue khusus untuk id_admin yang sedang login
$query_profil = mysqli_query($conn, "SELECT * FROM tbl_profil_venue WHERE id_admin = '$id_admin'");
$profil = mysqli_fetch_assoc($query_profil);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styleadmin.css">
    <title>Profil Venue - Admin Lapangan</title>
</head>
<body>
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

   <?php include '../components/sidebar.php'; ?>
   
   <main>
    <header>
         <button id="menuToggle" class="menu-toggle"><i class="fa-solid fa-bars"></i></button>
        <div class="searchbar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari Nama atau ID Booking">
        </div>
        <div class="profil-admin">
            <i class="fa-solid fa-bell fa-2x"></i>
            <i class="fa-solid fa-user-tie fa-2x"></i>
        </div>
    </header>

    <section class="halaman-adminlapangan">
        <div class="judul1-adminlapangan">
            <div class="judul-adminlapangan">
            <h1>Profil Venue</h1>
            <p>Kelola informasi publik, jam operasional, dan pengaturan pembayaran venue Anda.</p>
            </div>
        </div>
    </section>

<form action="../proses/proses_profil.php" method="POST" enctype="multipart/form-data">
    <section class="admin-profil">
        <div class="container-inti-adminprofil">
            <div class="judul-adminprofil">
                <span><i class="fa-solid fa-circle-info"></i> Informasi Umum</span>
            </div>
            <div class="inputan-adminprofil">
                <div class="nama-adminprofil">
                    <label for="">Nama Venue <span>*</span></label>
                    <input type="text" name="nama_venue" value="<?= $profil['nama_venue'] ?>" required>
                </div>

                <div class="desk-adminprofil full-width">
                    <label for="">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3"><?= $profil['deskripsi'] ?></textarea>
                    <span>Maksimal 300 karakter. Ditampilkan di halaman penyewaan pelanggan.</span>
                </div>

                <div class="kontak-adminprofil">
                    <div class="medsos">
                        <label for="">No Telepon / WhatsApp</label>
                        <div class="medsos-wrapper">
                            <i class="fa-brands fa-whatsapp"></i>
                            <input type="text" name="no_wa" value="<?= $profil['no_wa'] ?>">
                        </div>
                    </div>

                    <div class="medsos">
                        <label for="">Username Instagram</label>
                        <div class="medsos-wrapper">
                            <i class="fa-brands fa-square-instagram"></i>
                            <input type="text" name="instagram" value="<?= $profil['instagram'] ?>">
                        </div>
                    </div>
                </div>

                <div class="alamat-adminprofil full-width">
                    <label for="">Alamat Lengkap</label>
                    <div class="alamat-wrapper full-width">
                        <input type="text" name="alamat" value="<?= $profil['alamat'] ?>">
                    </div>
                </div>

                <div class="lokasi-adminprofil full-width">
                    <label for="">Link Google Maps</label>
                    <div class="lokasi-wrapper">
                        <i class="fa-solid fa-map"></i>
                        <input type="text" name="link_maps" value="<?= $profil['link_maps'] ?>">
                    </div>
                </div>
            </div>
            
            <div style="padding: 20px; text-align: right; border-top: 1px solid var(--border-color); margin-top: 20px;">
                <button type="submit" name="update_profil" class="btn-primary" style="padding: 12px 25px; border:none; border-radius: 8px; background-color: var(--primary); color: white; cursor:pointer; font-family: 'Poppins'; font-weight:bold;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Simpan Perubahan Profil
                </button>
            </div>
        </div>

        <div class="right-column">
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-image"></i> Logo Venue</h2>
                </div>
                <div class="upload-photo-container">
                    <div class="photo-preview">
                        <img src="../assets/img/<?= $profil['logo'] ?: 'logo.png' ?>" alt="Logo Venue" id="previewImage">
                    </div>
                    <input type="hidden" name="logo_lama" value="<?= $profil['logo'] ?>">
                    <input type="file" id="uploadLogo" name="logo_baru" accept="image/*" style="display: none;">
                    <button type="button" class="btn-upload" onclick="document.getElementById('uploadLogo').click()">Ganti Logo</button>
                    <span class="form-hint" style="text-align: center;">Format: JPG, PNG, atau SVG.<br>Ukuran maksimal 2MB.</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-clock"></i> Jam Operasional</h2>
                </div>
                <div class="form-group">
                    <label>Jam Buka</label>
                    <input type="time" name="jam_buka" value="<?= substr($profil['jam_buka'], 0, 5) ?>">
                </div>
                <div class="form-group">
                    <label>Jam Tutup</label>
                    <input type="time" name="jam_tutup" value="<?= substr($profil['jam_tutup'], 0, 5) ?>">
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fa-solid fa-gear"></i> Pengaturan Booking</h2>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Booking Online Aktif</h4>
                        <p>Terima pesanan melalui aplikasi</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="booking_online_aktif" value="1" <?= $profil['booking_online_aktif'] == 1 ? 'checked' : '' ?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Wajib DP (Uang Muka)</h4>
                        <p>Pelanggan wajib bayar minimal 50%</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="wajib_dp" value="1" <?= $profil['wajib_dp'] == 1 ? 'checked' : '' ?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </div>
    </section>
</form>

   </main>
<script src="../assets/js/script.js"></script>
</body>
</html>