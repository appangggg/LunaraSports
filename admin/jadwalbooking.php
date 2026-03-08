<?php
session_start();
if (!isset($_SESSION['status_login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$id_admin = $_SESSION['id_admin'];

// Dropdown pilihan lapangan hanya memunculkan lapangan miliknya
$query_lapangan = mysqli_query($conn, "SELECT * FROM tbl_lapangan WHERE status_lapangan = 'Aktif' AND id_admin = '$id_admin'");

// Tabel booking hanya memunculkan bookingan miliknya
$query_booking = mysqli_query($conn, "SELECT b.*, l.nama_lapangan FROM tbl_booking b LEFT JOIN tbl_lapangan l ON b.id_lapangan = l.id_lapangan WHERE b.id_admin = '$id_admin' ORDER BY b.tanggal_main DESC, b.waktu_mulai ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styleadmin.css">
    <title>Jadwal & Booking - Admin Lapangan</title>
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
            <h1>Jadwal & Booking</h1>
            <p>Atur jadwal lapangan dan kelola pemesanan secara efisien.</p>
            </div>
        </div>
    </section>

<section class="container-jenis-lapangan">
    <div class="filter-lapangan">
        <div class="tanggal-lapangan">
            <label for="">Pilih Jadwal</label>
            <input type="date" value="<?= date('Y-m-d') ?>">
        </div> 
        <div class="pilih-lapangan">
            <label for="">Pilih Lapangan</label>
            <select name="" id="">
                <option value="">Semua Lapangan</option>
                <?php 
                // Looping untuk filter lapangan
                mysqli_data_seek($query_lapangan, 0); // Reset pointer
                while($lap = mysqli_fetch_assoc($query_lapangan)) {
                    echo "<option value='{$lap['id_lapangan']}'>{$lap['nama_lapangan']}</option>";
                }
                ?>
            </select>
        </div>
    </div>
    <a href="#" id="btnTambahBooking" class="btn-tambah" onclick="resetFormBooking()"><i class="fa-solid fa-plus"></i> Booking Manual</a>
</section>

<section class="table-container">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Lapangan</th>
                <th>Status</th>
                <th>Detail Pemesanan</th>
                <th>Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($query_booking) > 0) {
                while($row = mysqli_fetch_assoc($query_booking)) { 
                    // Logika warna status
                    $bg_status = "gray";
                    if($row['status_main'] == 'Sedang Main') $bg_status = "rgb(74, 181, 227)";
                    else if($row['status_main'] == 'Akan Datang') $bg_status = "green";
                    else if($row['status_main'] == 'Selesai') $bg_status = "#666";
            ?>
            <tr>
                <td class="waktu-table"><?= substr($row['waktu_mulai'],0,5) ?> - <?= substr($row['waktu_selesai'],0,5) ?></td>
                <td><?= $row['nama_lapangan'] ?></td>
                <td class="status-table"><span style="background-color: <?= $bg_status ?>;"><?= $row['status_main'] ?></span></td>
                <td class="pemesan-table"><?= $row['nama_pemesan'] ?> <span><?= $row['kode_booking'] ?> | <?= $row['no_hp'] ?></span></td>
                <td><?= $row['status_pembayaran'] ?> <br><small>(<?= $row['metode_pembayaran'] ?>)</small></td>
                <td>
                    <div class="aksi-button" style="display: flex; gap: 5px;">
                        <button type="button" style="background-color: rgb(255, 235, 153); color: orange; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;" onclick='editBooking(<?= json_encode($row) ?>)'>
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>

                        <a href="../proses/proses_booking.php?hapus=<?= $row['id_booking'] ?>" onclick="return confirm('Hapus booking ini?')">
                            <button type="button" style="background-color: rgb(245, 199, 199); color: red; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </a>
                    </div>
                </td>
            </tr>
            <?php } } else { ?>
            <tr><td colspan="6" style="text-align:center; padding: 20px;">Belum ada jadwal hari ini</td></tr>
            <?php } ?>
        </tbody>
    </table>
</section>

<section id="modalBooking" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fa-solid fa-calendar-plus"></i> Tambah Booking Manual</h2>
            <button id="closeModalBtn" class="close-btn"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
           <form id="formBookingManual" action="../proses/proses_booking.php" method="POST">
                <input type="hidden" name="id_booking" id="idBooking">

                <div class="form-group-modal">
                    <label for="namaPemesan">Nama Pemesan</label>
                    <input type="text" id="namaPemesan" name="nama_pemesan" placeholder="Masukkan nama pelanggan" required>
                </div>
                
                <div class="form-group-modal">
                    <label for="noHp">No. Telepon / WhatsApp</label>
                    <input type="tel" id="noHp" name="no_hp" placeholder="Contoh: 08123456789" required>
                </div>

                <div class="form-group-modal flex-2">
                    <div class="flex-item">
                        <label for="tanggalBooking">Tanggal Main</label>
                        <input type="date" id="tanggalBooking" name="tanggal_main" required>
                    </div>
                    <div class="flex-item">
                        <label for="lapanganBooking">Pilih Lapangan</label>
                        <select id="lapanganBooking" name="id_lapangan" required>
                            <option value="">-- Pilih Lapangan --</option>
                            <?php 
                            mysqli_data_seek($query_lapangan, 0);
                            while($lap = mysqli_fetch_assoc($query_lapangan)) {
                                echo "<option value='{$lap['id_lapangan']}'>{$lap['nama_lapangan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group-modal flex-2">
                    <div class="flex-item">
                        <label for="waktuMulai">Jam Mulai</label>
                        <select id="waktuMulai" name="waktu_mulai" required>
                            <option value="">-- Pilih Jam --</option>
                            <option value="08:00">08:00</option>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="22:00">22:00</option>
                            <option value="23:00">23:00</option>
                        </select>
                    </div>
                    <div class="flex-item">
                        <label for="waktuSelesai">Jam Selesai</label>
                        <select id="waktuSelesai" name="waktu_selesai" required>
                            <option value="">-- Pilih Jam --</option>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="15:00">15:00</option>
                            <option value="16:00">16:00</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="22:00">22:00</option>
                            <option value="23:00">23:00</option>
                            <option value="00:00">00:00 (Selesai)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-modal flex-2">
                    <div class="flex-item">
                        <label for="metodeBayar">Metode Pembayaran</label>
                        <select id="metodeBayar" name="metode_pembayaran" required>
                            <option value="Cash">Cash (Di Tempat)</option>
                            <option value="Transfer BNI">Transfer BNI</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                    <div class="flex-item">
                        <label for="statusPembayaran">Status Bayar</label>
                        <select id="statusPembayaran" name="status_pembayaran" required>
                            <option value="Lunas">Lunas</option>
                            <option value="Belum Lunas">Belum Lunas</option>
                            <option value="DP">DP (Uang Muka)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-modal">
                    <label for="statusMain">Status Main (Aktivitas)</label>
                    <select id="statusMain" name="status_main" required>
                        <option value="Akan Datang">Akan Datang</option>
                        <option value="Sedang Main">Sedang Main</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Batal">Batal / Cancel</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" id="batalModalBtn" class="btn-outline">Batal</button>
                    <button type="submit" name="simpan_booking" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Booking</button>
                </div>
            </form>
        </div>
    </div>
</section>
   </main>
   <script src="../assets/js/script.js?v=<?= time() ?>"></script>

</body>
</html>