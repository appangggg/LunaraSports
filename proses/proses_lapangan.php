<?php
// 1. Mulai session untuk mengambil ID Admin yang sedang login
session_start();
include '../config/koneksi.php';

// Pastikan yang mengakses ini sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 2. Tangkap ID Admin yang sedang login!
$id_admin = $_SESSION['id_admin'];

// --- PROSES TAMBAH & EDIT LAPANGAN ---
if (isset($_POST['simpan_lapangan'])) {
    $id_lapangan     = $_POST['id_lapangan'];
    $nama_lapangan   = $_POST['nama_lapangan'];
    $tipe_lantai     = $_POST['tipe_lantai'];
    $harga_per_jam   = $_POST['harga_per_jam'];
    $status_lapangan = $_POST['status_lapangan'];
    $fasilitas       = $_POST['fasilitas'];
    
    // Proses Upload Foto Sederhana
    $foto_lama = $_POST['foto_lama'];
    $foto_lapangan = $foto_lama; // Default gunakan foto lama
    
    // Cek jika ada foto baru yang diupload
    if (isset($_FILES['foto_lapangan']) && $_FILES['foto_lapangan']['error'] == 0) {
        $nama_file = $_FILES['foto_lapangan']['name'];
        $tmp_file  = $_FILES['foto_lapangan']['tmp_name'];
        
        $foto_baru = time() . '_' . $nama_file;
        $direktori = "../assets/img/" . $foto_baru;
        
        if (move_uploaded_file($tmp_file, $direktori)) {
            $foto_lapangan = $foto_baru;
        }
    }

    // CEK: TAMBAH BARU ATAU EDIT?
    if (empty($id_lapangan)) {
        // JIKA TAMBAH DATA BARU -> Masukkan id_admin ke tabel!
        $query = "INSERT INTO tbl_lapangan (id_admin, nama_lapangan, tipe_lantai, harga_per_jam, status_lapangan, fasilitas, foto_lapangan) 
                  VALUES ('$id_admin', '$nama_lapangan', '$tipe_lantai', '$harga_per_jam', '$status_lapangan', '$fasilitas', '$foto_lapangan')";
    } else {
        // JIKA EDIT DATA -> Pastikan dia hanya bisa edit lapangan miliknya sendiri (AND id_admin = '$id_admin')
        $query = "UPDATE tbl_lapangan SET 
                    nama_lapangan = '$nama_lapangan',
                    tipe_lantai = '$tipe_lantai',
                    harga_per_jam = '$harga_per_jam',
                    status_lapangan = '$status_lapangan',
                    fasilitas = '$fasilitas',
                    foto_lapangan = '$foto_lapangan'
                  WHERE id_lapangan = '$id_lapangan' AND id_admin = '$id_admin'";
    }

    if(mysqli_query($conn, $query)) {
        header("Location: ../admin/fasilitaslapangan.php?pesan=berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit;
}

// --- PROSES HAPUS LAPANGAN ---
if (isset($_GET['hapus'])) {
    $id_lapangan = $_GET['hapus'];
    
    // Saat menghapus, pastikan yang dihapus benar-benar lapangan milik id_admin ini
    $query = "DELETE FROM tbl_lapangan WHERE id_lapangan = '$id_lapangan' AND id_admin = '$id_admin'";
    
    if(mysqli_query($conn, $query)) {
        header("Location: ../admin/fasilitaslapangan.php?pesan=hapus");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit;
}
?>