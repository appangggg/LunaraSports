<?php
// Ambil data profil untuk sidebar (Logo & Nama Venue)
$q_profil_sidebar = mysqli_query($conn, "SELECT nama_venue, logo FROM tbl_profil_venue WHERE id_admin = '$id_admin'");
$profil_sidebar = mysqli_fetch_assoc($q_profil_sidebar);

// KODE PERTAHANAN: Cek apakah data profil ada. Jika tidak, pakai nilai default.
$logo_tampil = ($profil_sidebar && $profil_sidebar['logo']) ? $profil_sidebar['logo'] : 'logo.png';
$nama_tampil = ($profil_sidebar && $profil_sidebar['nama_venue']) ? $profil_sidebar['nama_venue'] : 'Venue Baru';
?>

<aside>
    <div class="aside2">
        <div class="logo-aside">
            <img src="../assets/img/<?= $logo_tampil ?>" alt="Logo">
            <div class="teks-logo">
                <h1>Admin Venue </h1>
                <p><?= $nama_tampil ?></p>
            </div>
        </div>

        <ul class="nav-aside">
            <li><a href="adminlapangan.php"><i class="fa-solid fa-house"></i>Ringkasan</a></li>
            <li><a href="jadwalbooking.php"><i class="fa-solid fa-calendar-days"></i>Jadwal & Booking</a></li>
            <li><a href="fasilitaslapangan.php"><i class="fa-solid fa-futbol"></i>Fasilitas Lapangan</a></li>
            <li><a href="pendapatanadmin.php"><i class="fa-solid fa-wallet"></i>Pendapatan</a></li>
            <li><a href="profiladmin.php"><i class="fa-solid fa-shop"></i>Profil Venue</a></li>
        </ul>
    </div>
    
    <div class="logout-button">
        <a href="../auth/logout.php" onclick="return confirm('Yakin ingin keluar dari sistem?')">
            <span><i class="fa-solid fa-right-from-bracket"></i>Logout</span>
        </a>
    </div>
</aside>