<?php
include '../config/koneksi.php';

// Ambil parameter tanggal saat ini
$bulan_ini = date('m');
$tahun_ini = date('Y');
$hari_ini  = date('Y-m-d');

// 1. Hitung Total Pendapatan Bulan Ini (Hanya yang status pembayarannya Lunas)
$q_pendapatan_bulan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM tbl_booking WHERE MONTH(tanggal_main) = '$bulan_ini' AND YEAR(tanggal_main) = '$tahun_ini' AND status_pembayaran = 'Lunas'");
$d_pendapatan_bulan = mysqli_fetch_assoc($q_pendapatan_bulan);
$total_bulan_ini = $d_pendapatan_bulan['total'] ? $d_pendapatan_bulan['total'] : 0;

// 2. Hitung Total Booking Selesai
$q_booking_selesai = mysqli_query($conn, "SELECT COUNT(*) as jumlah FROM tbl_booking WHERE status_main = 'Selesai'");
$d_booking_selesai = mysqli_fetch_assoc($q_booking_selesai);
$total_booking_selesai = $d_booking_selesai['jumlah'];

// 3. Menunggu Pembayaran (Status: Belum Lunas)
$q_belum_lunas = mysqli_query($conn, "SELECT SUM(total_harga) as total, COUNT(*) as jumlah FROM tbl_booking WHERE status_pembayaran = 'Belum Lunas'");
$d_belum_lunas = mysqli_fetch_assoc($q_belum_lunas);
$total_belum_lunas = $d_belum_lunas['total'] ? $d_belum_lunas['total'] : 0;
$jumlah_belum_lunas = $d_belum_lunas['jumlah'];

// 4. Pendapatan Hari Ini
$q_pendapatan_hari = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM tbl_booking WHERE tanggal_main = '$hari_ini' AND status_pembayaran = 'Lunas'");
$d_pendapatan_hari = mysqli_fetch_assoc($q_pendapatan_hari);
$total_hari_ini = $d_pendapatan_hari['total'] ? $d_pendapatan_hari['total'] : 0;

// 5. Riwayat Transaksi (Semua data booking diurutkan dari yang terbaru)
$query_riwayat = mysqli_query($conn, "SELECT b.*, l.nama_lapangan FROM tbl_booking b LEFT JOIN tbl_lapangan l ON b.id_lapangan = l.id_lapangan ORDER BY b.created_at DESC LIMIT 50");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styleadmin.css">
    <title>Pendapatan - Admin Lapangan</title>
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
            <h1>Pendapatan & Laporan</h1>
            <p>Pantau laporan keuangan, tren penyewaan, dan riwayat transaksi.</p>
            </div>
            <div class="tanggal-admin">
                <input type="date" value="<?= date('Y-m-d') ?>">
                <div class="exportlaporan" style="cursor:pointer;" onclick="alert('Fitur Export Excel akan segera hadir!')">
                    <span><i class="fa-solid fa-file-excel"></i> Export Laporan</span>
                </div>
            </div>   
        </div>
    </section>

<section class="container-pendapatan">
    <div class="container-pendapatan1">
        <span><i class="fa-solid fa-money-bill-wave"></i></span>
        <div class="teks-container-pendapatan">
            <p>Total Pendapatan (Bulan Ini)</p>
            <h3>Rp <?= number_format($total_bulan_ini, 0, ',', '.') ?></h3>
            <span><i class="fa-solid fa-arrow-trend-up"></i> Live Data</span>
        </div>
    </div>

    <div class="container-pendapatan1">
        <span><i class="fa-solid fa-calendar-check" style="background-color:rgb(179, 217, 255); color: rgb(35, 35, 171);"></i></span>
        <div class="teks-container-pendapatan">
            <p>Total Booking Selesai</p>
            <h3><?= $total_booking_selesai ?></h3>
            <span><i class="fa-solid fa-arrow-trend-up"></i> Seluruh Waktu</span>
        </div>
    </div>

    <div class="container-pendapatan1">
        <span><i class="fa-solid fa-clock-rotate-left" style="color: #ff8800; background-color: #fff0e6;"></i></span>
        <div class="teks-container-pendapatan">
            <p>Menunggu Pembayaran</p>
            <h3>Rp <?= number_format($total_belum_lunas, 0, ',', '.') ?></h3>
            <span style="color: red;"><i class="fa-solid fa-circle-exclamation" style="color: red;"></i> <?= $jumlah_belum_lunas ?> Booking tertunda</span>
        </div>
    </div>

    <div class="container-pendapatan1">
        <span><i class="fa-solid fa-wallet" style="background-color: #f0e6ff; color: #8800ff;"></i></span>
        <div class="teks-container-pendapatan">
            <p>Pendapatan Hari Ini</p>
            <h3>Rp <?= number_format($total_hari_ini, 0, ',', '.') ?></h3>
            <span><i class="fa-solid fa-arrow-trend-up"></i> Hari Ini</span>
        </div>
    </div>
</section>

<section class="container-table-pendapatan">
    <div class="judul-container-table-pendapatan">
        <h1>Riwayat Transaksi Terbaru</h1>
    </div>
    <div class="container-table-pendapatan1">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Main</th>
                    <th>Detail Lapangan</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($query_riwayat) > 0) {
                    while($row = mysqli_fetch_assoc($query_riwayat)) { 
                        // Format tanggal indonesia sederhana
                        $tgl = date('d M Y', strtotime($row['tanggal_main']));
                        
                        // Set warna badge
                        $badge_bg = "green";
                        if($row['status_pembayaran'] == 'Belum Lunas') $badge_bg = "red";
                        if($row['status_pembayaran'] == 'DP') $badge_bg = "orange";
                ?>
                <tr>
                    <td class="id-pendapatan"><b><?= $row['kode_booking'] ?></b></td>
                    <td><?= $row['nama_pemesan'] ?></td>
                    <td><?= $tgl ?>, <?= substr($row['waktu_mulai'],0,5) ?> - <?= substr($row['waktu_selesai'],0,5) ?></td>
                    <td><?= $row['nama_lapangan'] ?></td>
                    <td style="font-weight: 800;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td class="status-pendapatan"><span style="background-color: <?= $badge_bg ?>; padding: 5px 10px; color: white; border-radius: 10px; font-size: 12px;"><?= $row['status_pembayaran'] ?></span></td>
                    <td><a href="jadwalbooking.php" style="color:var(--primary-dark);"><i class="fa-solid fa-eye"></i></a></td>
                </tr>
                <?php } } else { ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Belum ada riwayat transaksi.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
   </main>
<script src="../assets/js/script.js"></script>
</body>
</html>