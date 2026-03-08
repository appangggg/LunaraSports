document.addEventListener('DOMContentLoaded', () => {
    const modalBooking = document.getElementById('modalBooking');
    const btnCloseModal = document.getElementById('closeModalBtn');
    const btnBatalModal = document.getElementById('batalModalBtn');
    const formBookingManual = document.getElementById('formBookingManual');
    
    // Element Select untuk jam
    const waktuMulai = document.getElementById('waktuMulai');
    const waktuSelesai = document.getElementById('waktuSelesai');

    if (!modalBooking) return; 

    // Target tombol buka modal (menangani id atau anchor tag)
    const btnOpenModal = document.querySelectorAll('#btnTambahBooking, a[href="Booking Manual"]');

    // Fungsi buka modal
    const openModal = (e) => {
        e.preventDefault();
        modalBooking.classList.remove('hidden');
    };

    // Fungsi tutup modal
    const closeModal = () => {
        modalBooking.classList.add('hidden');
        if (formBookingManual) formBookingManual.reset(); // Kosongkan input setelah ditutup
    };

    // Pasang event click ke tombol
    btnOpenModal.forEach(btn => btn.addEventListener('click', openModal));
    if (btnCloseModal) btnCloseModal.addEventListener('click', closeModal);
    if (btnBatalModal) btnBatalModal.addEventListener('click', closeModal);

    // Klik di luar kotak modal untuk menutup
    window.addEventListener('click', (e) => {
        if (e.target === modalBooking) closeModal();
    });

    // --- LOGIKA VALIDASI JAM ---
    if (waktuMulai && waktuSelesai) {
        waktuMulai.addEventListener('change', function() {
            const jamMulai = parseInt(this.value); 
            
            if (isNaN(jamMulai)) {
                // Reset jam selesai jika jam mulai kosong
                Array.from(waktuSelesai.options).forEach(opt => opt.disabled = false);
                return;
            }

            let opsiValidPertama = -1;

            Array.from(waktuSelesai.options).forEach((opt, index) => {
                if (opt.value === "") return; 
                
                let jamSelesai = parseInt(opt.value);
                if (jamSelesai === 0) jamSelesai = 24; // 00:00 dihitung sebagai 24 (tengah malam)

                // Menonaktifkan opsi jam selesai yang berada sebelum atau sama dengan jam mulai
                if (jamSelesai <= jamMulai) {
                    opt.disabled = true;
                } else {
                    opt.disabled = false;
                    if (opsiValidPertama === -1) opsiValidPertama = index;
                }
            });

            // Auto-pindah jika jam selesai yang dipilih sebelumnya jadi tidak valid
            const jamSelesaiSekarang = parseInt(waktuSelesai.value) === 0 ? 24 : parseInt(waktuSelesai.value);
            if (waktuSelesai.value === "" || jamSelesaiSekarang <= jamMulai) {
                if (opsiValidPertama !== -1) {
                    waktuSelesai.selectedIndex = opsiValidPertama;
                }
            }
        });
    }

    // CATATAN: Blok aksi submit form (e.preventDefault) sudah dihapus di sini
    // agar form bisa diproses langsung oleh PHP.
});

// === SCRIPT SIDEBAR RESPONSIVE ===
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('aside');
    const overlay = document.getElementById('sidebarOverlay');

    // Fungsi untuk membuka/menutup sidebar
    const toggleSidebar = () => {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        
        // Mencegah body bisa di-scroll saat menu HP terbuka
        if(sidebar.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    };

    // Eksekusi jika tombol menu ada
    if (menuToggle) {
        menuToggle.addEventListener('click', toggleSidebar);
    }

    // Tutup menu kalau area gelap (overlay) diklik
    if (overlay) {
        overlay.addEventListener('click', toggleSidebar);
    }
});
// ==========================================
// SCRIPT MODAL FASILITAS LAPANGAN
// ==========================================
const modalLapangan = document.getElementById('modalLapangan');
const btnTambahLapangan = document.getElementById('btnTambahLapangan');
const btnCloseModalLap = document.getElementById('closeModalLapBtn');
const btnBatalModalLap = document.getElementById('batalModalLapBtn');

if (modalLapangan) {
    // Fungsi Tutup Modal
    const closeModalLap = () => {
        modalLapangan.classList.add('hidden');
    };

    // Fungsi Buka Modal (Mode Tambah Baru)
    window.resetFormLapangan = () => {
        document.getElementById('modalTitleLap').innerHTML = '<i class="fa-solid fa-futbol"></i> Tambah Lapangan Baru';
        document.querySelector('#modalLapangan form').reset();
        document.getElementById('idLapangan').value = ''; // Kosongkan ID
        modalLapangan.classList.remove('hidden');
    };

    // Fungsi Buka Modal (Mode Edit Data)
    // Menerima data JSON dari atribut tombol edit di PHP
  // Fungsi Buka Modal (Mode Edit Data)
    window.editLapangan = (data) => {
        document.getElementById('modalTitleLap').innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Edit Lapangan';
        
        // Isi form dengan data yang sudah ada
        document.getElementById('idLapangan').value = data.id_lapangan;
        document.getElementById('namaLapangan').value = data.nama_lapangan;
        document.getElementById('tipeLantai').value = data.tipe_lantai;
        document.getElementById('hargaPerJam').value = data.harga_per_jam;
        document.getElementById('statusLapangan').value = data.status_lapangan;
        document.getElementById('fasilitas').value = data.fasilitas;
        
        // Ingat foto lamanya
        document.getElementById('fotoLama').value = data.foto_lapangan;
        // Kosongkan input file (karena input file tidak bisa diisi otomatis pakai JS demi keamanan browser)
        document.getElementById('fotoLapangan').value = ''; 

        modalLapangan.classList.remove('hidden');
    };
    // Event Listener Tutup
    if(btnCloseModalLap) btnCloseModalLap.addEventListener('click', closeModalLap);
    if(btnBatalModalLap) btnBatalModalLap.addEventListener('click', closeModalLap);
    window.addEventListener('click', (e) => {
        if (e.target === modalLapangan) closeModalLap();
    });
}
// --- SCRIPT PREVIEW LOGO PROFIL ---
const uploadLogo = document.getElementById('uploadLogo');
const previewImage = document.getElementById('previewImage');

if (uploadLogo && previewImage) {
    uploadLogo.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
}
window.resetFormBooking = () => {
    const form = document.getElementById('formBookingManual');
    const modal = document.getElementById('modalBooking');
    if (form && modal) {
        document.querySelector('#modalBooking .modal-header h2').innerHTML = '<i class="fa-solid fa-calendar-plus"></i> Tambah Booking Manual';
        form.reset();
        document.getElementById('idBooking').value = ''; // Kosongkan ID
        modal.classList.remove('hidden');
    }
};

window.editBooking = (data) => {
    const modal = document.getElementById('modalBooking');
    if (modal) {
        document.querySelector('#modalBooking .modal-header h2').innerHTML = '<i class="fa-solid fa-pen-to-square"></i> Edit Booking';
        
        // Isi form dengan data dari database
        document.getElementById('idBooking').value = data.id_booking;
        document.getElementById('namaPemesan').value = data.nama_pemesan;
        document.getElementById('noHp').value = data.no_hp;
        document.getElementById('tanggalBooking').value = data.tanggal_main;
        document.getElementById('lapanganBooking').value = data.id_lapangan;
        
        document.getElementById('waktuMulai').value = data.waktu_mulai.substring(0, 5);
        document.getElementById('waktuSelesai').value = data.waktu_selesai.substring(0, 5);
        
        document.getElementById('metodeBayar').value = data.metode_pembayaran;
        document.getElementById('statusPembayaran').value = data.status_pembayaran;
        
        if (document.getElementById('statusMain')) {
            document.getElementById('statusMain').value = data.status_main;
        }

        modal.classList.remove('hidden');
    }
};