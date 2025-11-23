// File: assets/js/scan-mode.js

document.addEventListener('DOMContentLoaded', function() {
    // Ambil elemen berdasarkan ID
    const selector = document.getElementById('modeSelector');
    const modeAlert = document.getElementById('modeAlert');
    const modeInfo = document.getElementById('modeInfo');
    const alertIcon = document.getElementById('alertIcon');
    const recBadge = document.getElementById('recBadge');

    // Event Listener saat dropdown berubah
    selector.addEventListener('change', function() {
        const val = this.value;
        
        // 1. Reset Tampilan ke Default (Bersihkan class lama)
        this.className = 'form-select form-select-lg mb-2 text-center mode-select';
        modeAlert.className = 'alert d-flex align-items-center mb-0 py-2';
        recBadge.style.display = 'none'; 

        // 2. Logika Ganti Tampilan Sesuai Pilihan
        switch(val) {
            case 'manual':
                this.classList.add('border-primary', 'text-primary');
                modeAlert.classList.add('alert-info');
                alertIcon.className = 'fas fa-info-circle me-2';
                modeInfo.innerHTML = 'Scan QR akan membuka detail barang.';
                break;

            case 'KB':
                this.classList.add('border-success', 'text-success', 'bg-success-subtle');
                modeAlert.classList.add('alert-success', 'pulse-warning');
                alertIcon.className = 'fas fa-check-circle me-2';
                modeInfo.innerHTML = '⚡ <b>MODE AUTO:</b> Scan otomatis mengubah status jadi <b>BAIK (KB)</b>.';
                recBadge.style.display = 'inline-block';
                break;

            case 'RR':
                this.classList.add('border-warning', 'text-warning-emphasis', 'bg-warning-subtle');
                modeAlert.classList.add('alert-warning', 'pulse-warning');
                alertIcon.className = 'fas fa-exclamation-triangle me-2';
                modeInfo.innerHTML = '⚡ <b>HATI-HATI!</b> Scan otomatis mengubah status jadi <b>RUSAK RINGAN (RR)</b>.';
                recBadge.style.display = 'inline-block';
                break;

            case 'RB':
                this.classList.add('border-danger', 'text-danger', 'bg-danger-subtle');
                modeAlert.classList.add('alert-danger', 'pulse-warning');
                alertIcon.className = 'fas fa-skull-crossbones me-2'; 
                modeInfo.innerHTML = '⚡ <b>BAHAYA!</b> Scan otomatis mengubah status jadi <b>RUSAK BERAT (RB)</b>.';
                recBadge.style.display = 'inline-block';
                break;
        }
    });
});
