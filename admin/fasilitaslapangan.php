<?php
session_start();
if (!isset($_SESSION['status_login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$id_admin = $_SESSION['id_admin'];

// AMBIL DATA LAPANGAN HANYA MILIK ADMIN YANG LOGIN
$query_lapangan = mysqli_query($conn, "SELECT * FROM tbl_lapangan WHERE id_admin = '$id_admin' ORDER BY id_lapangan ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styleadmin.css">
    <title>Fasilitas Lapangan - Admin Venue</title>
</head>
<body>
    <div id="sidebarOverlay" class="sidebar-overlay"></div>
<?php include '../components/sidebar.php'; ?>
   <main>
    <header>
         <button id="menuToggle" class="menu-toggle"><i class="fa-solid fa-bars"></i></button>
        <div class="searchbar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari Lapangan...">
        </div>
        <div class="profil-admin">
            <i class="fa-solid fa-bell fa-2x"></i>
            <i class="fa-solid fa-user-tie fa-2x"></i>
        </div>
    </header>

    <section class="halaman-adminlapangan">
        <div class="judul1-adminlapangan">
            <div class="judul-adminlapangan">
            <h1>Fasilitas Lapangan</h1>
            <p>Kelola daftar lapangan, harga sewa, tipe lantai, dan fasilitas yang tersedia.</p>
            </div>
        </div>
    </section>

<section class="container-fasilitas-lapangan">
    <div class="filter-lapangan">
        <div class="pilih-lapangan">
            <label for="">Pilih Lapangan</label>
            <select name="" id="">
                <option value="">Semua Tipe</option>
                <option value="">Karpet Vinyl</option>
                <option value="">Semen </option>
                <option value="">Rumput Sintetis</option>
            </select>
        </div>
        <div class="pilih-lapangan">
            <label for="">Status</label>
            <select name="" id="">
                <option value="">Semua Status</option>
                <option value="">Aktif</option>
                <option value="">Perbaikan</option>
            </select>
        </div>
    </div>
    <a href="#" id="btnTambahLapangan" onclick="resetFormLapangan()"><i class="fa-solid fa-plus"></i> Tambah Lapangan</a>
</section>

<section class="container-lapangan">
    <?php 
    if(mysqli_num_rows($query_lapangan) > 0) {
        while($row = mysqli_fetch_assoc($query_lapangan)) { 
            // Atur warna badge status
            $badge_color = ($row['status_lapangan'] == 'Aktif') ? '#00cc7d' : 'red';
    ?>
    <div class="card-lapangan">
        <div class="card-desk">
         <div class="card-gambar">
    <img src="../assets/img/<?= $row['foto_lapangan'] ?: 'lapanganbdmn.jpg' ?>" alt="Lapangan">
    <span style="position: absolute; top: 10px; right: 10px; background-color: <?= $badge_color ?>; color: white; padding: 5px 12px; font-size: 12px; border-radius: 20px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
        <?= $row['status_lapangan'] ?>
    </span>
</div>
            <div class="card-desk2">
                <div class="card-judul">
                    <h1 class="judul-card-judul"><?= $row['nama_lapangan'] ?></h1>
                    <span class="fasilitas-lapangan"><?= $row['tipe_lantai'] ?></span>
                    <span class="harga-lapangan">Rp <?= number_format($row['harga_per_jam'], 0, ',', '.') ?><span class="harga-jam">/ Jam</span> </span>
                    <hr>
                </div>
                <ul class="list-fasilitas">
                    <?php 
                        // Memecah fasilitas yang dipisah koma menjadi list <li>
                        $fasilitas_arr = explode(',', $row['fasilitas']);
                        foreach($fasilitas_arr as $fas) {
                            if(trim($fas) != "") {
                                echo "<li><i class='fa-solid fa-check'></i> " . trim($fas) . "</li>";
                            }
                        }
                    ?>
                </ul>
                <div class="button-card">
                    <button onclick='editLapangan(<?= json_encode($row) ?>)'><i class="fa-solid fa-pen-to-square"></i>Edit</button>
                    <a href="../proses/proses_lapangan.php?hapus=<?= $row['id_lapangan'] ?>" onclick="return confirm('Hapus lapangan ini?')">
                        <button style="color: red; background-color: rgb(245, 199, 199); width: 100%;"><i class="fa-solid fa-trash"></i>Hapus</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php } } else { ?>
        <p style="text-align:center; padding: 20px; width: 100%;">Belum ada data lapangan.</p>
    <?php } ?>
</section>

<section id="modalLapangan" class="modal-overlay hidden">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitleLap"><i class="fa-solid fa-futbol"></i> Tambah Lapangan Baru</h2>
            <button id="closeModalLapBtn" class="close-btn"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
           <form action="../proses/proses_lapangan.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_lapangan" id="idLapangan">
    <input type="hidden" name="foto_lama" id="fotoLama"> 

    <div class="form-group-modal flex-2">
        <div class="flex-item">
            <label for="namaLapangan">Nama Lapangan</label>
            <input type="text" id="namaLapangan" name="nama_lapangan" placeholder="Cth: Lapangan 1" required>
        </div>
        <div class="flex-item">
            <label for="tipeLantai">Tipe Lantai</label>
            <select id="tipeLantai" name="tipe_lantai" required>
                <option value="Karpet Vinyl BWF">Karpet Vinyl BWF</option>
                <option value="Semen">Semen</option>
                <option value="Rumput Sintetis">Rumput Sintetis</option>
                <option value="Kayu (Parket)">Kayu (Parket)</option>
            </select>
        </div>
    </div>

    <div class="form-group-modal flex-2">
        <div class="flex-item">
            <label for="hargaPerJam">Harga Per Jam (Rp)</label>
            <input type="number" id="hargaPerJam" name="harga_per_jam" placeholder="Cth: 50000" required>
        </div>
        <div class="flex-item">
            <label for="statusLapangan">Status</label>
            <select id="statusLapangan" name="status_lapangan" required>
                <option value="Aktif">Aktif</option>
                <option value="Perbaikan">Perbaikan</option>
            </select>
        </div>
    </div>

    <div class="form-group-modal">
        <label for="fasilitas">Fasilitas (Pisahkan dengan koma)</label>
        <input type="text" id="fasilitas" name="fasilitas" placeholder="Cth: Pencahayaan LED, Kursi Wasit, Papan Skor" required>
    </div>

    <div class="form-group-modal">
        <label for="fotoLapangan">Upload Foto Lapangan <br><small style="color:gray;">(Kosongkan jika tidak ingin mengubah foto)</small></label>
        <input type="file" id="fotoLapangan" name="foto_lapangan" accept="image/png, image/jpeg, image/jpg" style="padding: 8px;">
    </div>

    <div class="modal-footer">
        <button type="button" id="batalModalLapBtn" class="btn-outline">Batal</button>
        <button type="submit" name="simpan_lapangan" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
    </div>
</form>
        </div>
    </div>
</section>

</main>
<script src="../assets/js/script.js"></script>
</body>
</html>