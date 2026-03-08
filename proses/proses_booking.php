<?php
// Mulai session di paling atas
session_start();

// Panggil koneksi database
include '../config/koneksi.php';

// Pastikan yang mengakses ini benar-benar admin yang sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_admin = $_SESSION['id_admin'];

// --- PROSES TAMBAH & EDIT BOOKING ---
if (isset($_POST['simpan_booking'])) {
    $id_booking        = $_POST['id_booking']; // Jika ada isinya, berarti EDIT
    
    $nama_pemesan      = $_POST['nama_pemesan'];
    $no_hp             = $_POST['no_hp'];
    $tanggal_main      = $_POST['tanggal_main'];
    $id_lapangan       = $_POST['id_lapangan'];
    $waktu_mulai       = $_POST['waktu_mulai'];
    $waktu_selesai     = $_POST['waktu_selesai'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $status_pembayaran = $_POST['status_pembayaran'];
    
    // Tangkap status main, kalau tidak ada defaultnya 'Akan Datang'
    $status_main       = isset($_POST['status_main']) ? $_POST['status_main'] : 'Akan Datang';

    // RUMUS MENGHITUNG TOTAL HARGA OTOMATIS
    $q_lapangan = mysqli_query($conn, "SELECT harga_per_jam FROM tbl_lapangan WHERE id_lapangan = '$id_lapangan'");
    $d_lapangan = mysqli_fetch_assoc($q_lapangan);
    $harga_per_jam = $d_lapangan['harga_per_jam'];

    $awal  = strtotime($waktu_mulai);
    $akhir = strtotime($waktu_selesai);
    if ($akhir <= $awal) { $akhir += 86400; }
    $durasi_jam = ($akhir - $awal) / 3600;
    $total_harga = $durasi_jam * $harga_per_jam;

    // CEK APAKAH INI TAMBAH BARU ATAU EDIT
    if (empty($id_booking)) {
        $kode_booking = "#LN-" . rand(1000, 9999);

        // SISIPKAN id_admin saat insert data
        $query = "INSERT INTO tbl_booking 
                  (id_admin, kode_booking, nama_pemesan, no_hp, tanggal_main, id_lapangan, waktu_mulai, waktu_selesai, total_harga, metode_pembayaran, status_pembayaran, status_main) 
                  VALUES 
                  ('$id_admin', '$kode_booking', '$nama_pemesan', '$no_hp', '$tanggal_main', '$id_lapangan', '$waktu_mulai', '$waktu_selesai', '$total_harga', '$metode_pembayaran', '$status_pembayaran', '$status_main')";
    } else {
        // JIKA ID ADA ISINYA = EDIT DATA (Pastikan mengedit miliknya sendiri)
        $query = "UPDATE tbl_booking SET 
                    nama_pemesan = '$nama_pemesan',
                    no_hp = '$no_hp',
                    tanggal_main = '$tanggal_main',
                    id_lapangan = '$id_lapangan',
                    waktu_mulai = '$waktu_mulai',
                    waktu_selesai = '$waktu_selesai',
                    total_harga = '$total_harga',
                    metode_pembayaran = '$metode_pembayaran',
                    status_pembayaran = '$status_pembayaran',
                    status_main = '$status_main'
                  WHERE id_booking = '$id_booking' AND id_admin = '$id_admin'";
    }

    if(mysqli_query($conn, $query)) {
        header("Location: ../admin/jadwalbooking.php?pesan=berhasil_simpan");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit;
} // <-- Ini penutup kurung kurawal untuk IF simpan_booking

// --- PROSES HAPUS BOOKING ---
if (isset($_GET['hapus'])) {
    $id_booking = $_GET['hapus'];
    // Pastikan dia hanya bisa menghapus jadwal miliknya sendiri
    $query = "DELETE FROM tbl_booking WHERE id_booking = '$id_booking' AND id_admin = '$id_admin'";
    if(mysqli_query($conn, $query)) {
        header("Location: ../admin/jadwalbooking.php?pesan=berhasil_hapus");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit;
}
?>