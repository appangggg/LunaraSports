<?php
session_start();
if (!isset($_SESSION['status_login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$hari_ini = date('Y-m-d');
// TANGKAP ID ADMIN YANG SEDANG LOGIN (INI KUNCI RAHASIANYA)
$id_admin = $_SESSION['id_admin']; 

// 1. Hitung Pendapatan Hari Ini (Tambahkan filter id_admin)
$q_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM tbl_booking WHERE tanggal_main = '$hari_ini' AND status_pembayaran IN ('Lunas', 'DP') AND id_admin = '$id_admin'");
$d_pendapatan = mysqli_fetch_assoc($q_pendapatan);
$pendapatan_hari_ini = $d_pendapatan['total'] ? $d_pendapatan['total'] : 0;

// 2. Hitung Jumlah Booking Hari Ini (Tambahkan filter id_admin)
$q_booking = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM tbl_booking WHERE tanggal_main = '$hari_ini' AND id_admin = '$id_admin'");
$d_booking = mysqli_fetch_assoc($q_booking);
$booking_hari_ini = $d_booking['jumlah'];

// TAMBAHKAN KEMBALI 2 BARIS INI:
$q_profil = mysqli_query($conn, "SELECT jam_buka, jam_tutup FROM tbl_profil_venue WHERE id_admin = '$id_admin'");
$profil = mysqli_fetch_assoc($q_profil);
// ==========================================
// RUMUS SISA SLOT DINAMIS
// ==========================================
$q_profil = mysqli_query($conn, "SELECT jam_buka, jam_tutup FROM tbl_profil_venue WHERE id_admin = '$id_admin'");
$profil = mysqli_fetch_assoc($q_profil);

// KODE PERTAHANAN: Jika profil ada, pakai jamnya. Jika tidak ada, pakai jam default.
$jam_buka_default = ($profil && $profil['jam_buka']) ? $profil['jam_buka'] : '08:00:00';
$jam_tutup_default = ($profil && $profil['jam_tutup']) ? $profil['jam_tutup'] : '22:00:00';

$buka = strtotime($jam_buka_default);
$tutup = strtotime($jam_tutup_default);
if ($tutup < $buka) { $tutup += 86400; } 
$jam_operasional = ($tutup - $buka) / 3600; 

// Ambil Jumlah Lapangan Aktif MILIK ADMIN INI SAJA
$q_lap = mysqli_query($conn, "SELECT COUNT(*) as jml FROM tbl_lapangan WHERE status_lapangan = 'Aktif' AND id_admin = '$id_admin'");
$d_lap = mysqli_fetch_assoc($q_lap);
$total_lapangan = $d_lap['jml'];

$total_slot_maksimal = $jam_operasional * $total_lapangan;
// ... (Kode hitung sisa slot di bawahnya biarkan sama) ...

// Hitung Total Jam Terbooking Hari Ini MILIK ADMIN INI SAJA
$q_booking_durasi = mysqli_query($conn, "SELECT waktu_mulai, waktu_selesai FROM tbl_booking WHERE tanggal_main = '$hari_ini' AND id_admin = '$id_admin'");
$jam_terpakai = 0;
while($row_durasi = mysqli_fetch_assoc($q_booking_durasi)) {
    $awal = strtotime($row_durasi['waktu_mulai']);
    $akhir = strtotime($row_durasi['waktu_selesai']);
    if ($akhir < $awal) { $akhir += 86400; }
    $durasi = ($akhir - $awal) / 3600;
    $jam_terpakai += $durasi;
}

$sisa_slot = $total_slot_maksimal - $jam_terpakai;
if ($sisa_slot < 0) $sisa_slot = 0; 
// ==========================================

// 4. Ambil Jadwal Main HARI INI MILIK ADMIN INI SAJA
$query_jadwal_hari_ini = mysqli_query($conn, "SELECT b.*, l.nama_lapangan FROM tbl_booking b LEFT JOIN tbl_lapangan l ON b.id_lapangan = l.id_lapangan WHERE b.tanggal_main = '$hari_ini' AND b.id_admin = '$id_admin' ORDER BY b.waktu_mulai ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styleadmin.css">
    <title>Dashboard Admin - Lunara Sports</title>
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
                <h1>Ringkasan Hari Ini</h1>
                <p>Pantau aktivitas dan ketersediaan lapangan Anda secara real-time.</p>
            </div>
            <div class="tanggal-admin">
                <input type="date" value="<?= $hari_ini ?>" readonly style="background: transparent; font-weight: bold; cursor: default;">
            </div>   
        </div>
    </section>

    <section class="container-ringkasan">
        <div class="container-ringkasan2">
            <i class="fa-solid fa-rupiah-sign fa-2x"></i>
            <div class="tekscontainer">
                <h3>Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></h3>
                <p>Pendapatan (Hari Ini)</p>
            </div>
        </div>

        <div class="container-ringkasan2">
            <i class="fa-solid fa-clipboard-list fa-2x"></i>
            <div class="tekscontainer">
                <h3><?= $booking_hari_ini ?> Pesanan</h3>
                <p>Booking Masuk Hari Ini</p>
            </div>
        </div>
<div class="container-ringkasan2">
            <i class="fa-solid fa-clock fa-2x"></i>
            <div class="tekscontainer">
                <h3><?= $sisa_slot ?> Jam</h3>
                <p>Sisa Slot Tersedia Hari Ini</p>
            </div>
        </div>

        <div class="container-ringkasan2">
            <i class="fa-solid fa-star fa-2x"></i>
            <div class="tekscontainer">
                <h3>4.8 / 5.0</h3>
                <p>Rating Lapangan</p>
            </div>
        </div>
    </section>

    <section class="table-container">
        <div class="judul-table-container">
            <h3>Jadwal Main Hari Ini</h3>
            <a href="jadwalbooking.php" class="btn-tambah"><i class="fa-solid fa-arrow-right"></i> Lihat Semua Booking</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pemesan</th>
                    <th>Lapangan</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($query_jadwal_hari_ini) > 0) {
                    while($row = mysqli_fetch_assoc($query_jadwal_hari_ini)) { 
                        $bg_status = "gray";
                        if($row['status_main'] == 'Sedang Main') $bg_status = "rgb(74, 181, 227)";
                        else if($row['status_main'] == 'Akan Datang') $bg_status = "green";
                        else if($row['status_main'] == 'Selesai') $bg_status = "#666";
                ?>
                <tr>
                    <td class="waktu-table"><?= substr($row['waktu_mulai'],0,5) ?> - <?= substr($row['waktu_selesai'],0,5) ?></td>
                    <td class="pemesan-table"><?= $row['nama_pemesan'] ?> <span><?= $row['kode_booking'] ?></span></td>
                    <td><?= $row['nama_lapangan'] ?></td>
                    <td><?= $row['status_pembayaran'] ?></td>
                    <td class="status-table"><span style="background-color: <?= $bg_status ?>;"><?= $row['status_main'] ?></span></td>
                </tr>
                <?php } } else { ?>
                <tr><td colspan="5" style="text-align:center; padding: 20px;">Tidak ada jadwal untuk hari ini.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

   </main>
<script src="../assets/js/script.js"></script>
</body>
</html>