<?php
include '../config/koneksi.php';

if (isset($_POST['update_profil'])) {
    $nama_venue  = $_POST['nama_venue'];
    $deskripsi   = $_POST['deskripsi'];
    $no_wa       = $_POST['no_wa'];
    $instagram   = $_POST['instagram'];
    $alamat      = $_POST['alamat'];
    $link_maps   = $_POST['link_maps'];
    $jam_buka    = $_POST['jam_buka'];
    $jam_tutup   = $_POST['jam_tutup'];
    
    // Checkbox HTML: Jika tidak dicentang, POST tidak akan mengirimkan data. 
    // Jadi kita akali dengan ternary operator (Jika ada isinya = 1, jika kosong = 0)
    $booking_online_aktif = isset($_POST['booking_online_aktif']) ? 1 : 0;
    $wajib_dp             = isset($_POST['wajib_dp']) ? 1 : 0;

    // --- PROSES UPLOAD LOGO BARU ---
    $logo_lama = $_POST['logo_lama'];
    $logo      = $logo_lama; // Default gunakan logo lama
    
    if (isset($_FILES['logo_baru']) && $_FILES['logo_baru']['error'] === 0) {
        $nama_file = $_FILES['logo_baru']['name'];
        $tmp_file  = $_FILES['logo_baru']['tmp_name'];
        
        $logo_baru = time() . '_logo_' . $nama_file;
        $direktori = "../assets/img/" . $logo_baru;
        
        if(move_uploaded_file($tmp_file, $direktori)){
            $logo = $logo_baru;
        }
    }

    // Query Update untuk id_venue = 1
    $query = "UPDATE tbl_profil_venue SET 
                nama_venue = '$nama_venue',
                deskripsi = '$deskripsi',
                no_wa = '$no_wa',
                instagram = '$instagram',
                alamat = '$alamat',
                link_maps = '$link_maps',
                jam_buka = '$jam_buka',
                jam_tutup = '$jam_tutup',
                booking_online_aktif = '$booking_online_aktif',
                wajib_dp = '$wajib_dp',
                logo = '$logo'
              WHERE id_venue = 1";

    if(mysqli_query($conn, $query)) {
        header("Location: ../admin/profiladmin.php?pesan=sukses_update");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit;
}
?>