// File: assets/js/camera-handler.js

// 1. Setup Audio dari file yang sudah disediakan
// Path relative dari file HTML (views/admin/scan-masal.php) menuju assets/audio/beep.mp3
const beepSound = new Audio("../../assets/audio/beep.mp3");

// Fungsi Memainkan Suara
function playScanSound() {
    beepSound.currentTime = 0;
    beepSound.play().catch(e => console.error("Gagal memutar suara (Browser memblokir autoplay):", e));
}

// Fungsi Efek Visual (Jepretan/Flash)
function triggerFlashEffect() {
    const flashDiv = document.createElement("div");
    flashDiv.className = "scan-flash";
    
    const readerContainer = document.getElementById("reader");
    if (readerContainer) {
        readerContainer.appendChild(flashDiv);
        setTimeout(() => { flashDiv.remove(); }, 300);
    }
}

// --- LOGIKA KAMERA ---

const html5QrCode = new Html5Qrcode("reader");
let isProcessing = false; 

const config = { 
    fps: 10, 
    qrbox: { width: 250, height: 250 },
    aspectRatio: 1.0 
};

const qrCodeSuccessCallback = (decodedText, decodedResult) => {
    if (isProcessing) return; 
    isProcessing = true;

    // 1. Mainkan Efek (Suara & Flash)
    playScanSound();
    triggerFlashEffect();

    // 2. Ambil Mode
    const mode = document.getElementById('modeSelector').value;

    // 3. Kirim ke Server
    fetch('../../action/api_scan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ qr_code: decodedText, mode: mode })
    })
    .then(response => response.json())
    .then(data => {
        
        // --- LOGIKA BARU ---
        if (data.status === 'success') {
            
            // Cek Mode Apa?
            if (mode === 'manual') {
                // JIKA MODE BACA: Redirect ke Halaman Detail
                // Kita asumsikan API mengembalikan ID Aset (Kita perlu update api_scan.php sedikit)
                if (data.data.id_aset) {
                     // Mainkan suara dulu
                    playScanSound();
                    // Redirect
                    window.location.href = 'aset-tetap/detail.php?id=' + data.data.id_aset;
                } else {
                    alert('ID Aset tidak ditemukan di response server.');
                }
                return; // Stop script, jangan tambah log
            } 
            
            // JIKA MODE UPDATE (KB/RR/RB): Tetap pakai Log bawah
            addLogItem(data, mode);
        } else {
             // Jika error (barang tidak ketemu)
             addLogItem(data, mode);
        }
    })
    .catch((error) => {
        console.error('Error:', error);
    })
    .finally(() => {
        setTimeout(() => { isProcessing = false; }, 1500);
    });
};

// Fungsi UI Log
function addLogItem(response, mode) {
    const logList = document.getElementById('scanLog');
    let badgeClass = 'bg-secondary';
    let iconClass = 'fa-box';
    let statusText = 'Info';

    if (response.status === 'success') {
        if (response.action === 'update') {
            if (mode === 'KB') { badgeClass = 'bg-success'; statusText = 'Set KB'; iconClass = 'fa-check'; }
            if (mode === 'RR') { badgeClass = 'bg-warning text-dark'; statusText = 'Set RR'; iconClass = 'fa-exclamation-triangle'; }
            if (mode === 'RB') { badgeClass = 'bg-danger'; statusText = 'Set RB'; iconClass = 'fa-skull-crossbones'; }
        } else {
            badgeClass = 'bg-info text-dark';
            statusText = 'Dibaca';
            iconClass = 'fa-eye';
        }
    } else {
        badgeClass = 'bg-dark';
        statusText = 'Gagal';
        iconClass = 'fa-times';
    }

    const itemHTML = `
        <li class="list-group-item d-flex justify-content-between align-items-center animate__animated animate__fadeInTop">
            <div class="d-flex align-items-center">
                <div class="bg-light rounded p-2 me-3 text-secondary">
                    <i class="fas ${iconClass}"></i>
                </div>
                <div>
                    <span class="fw-bold d-block text-dark">${response.data ? response.data.nama_barang : 'QR Tidak Dikenal'}</span>
                    <small class="text-muted" style="font-size:0.8em;">${response.data ? response.data.kode_barang : response.message}</small>
                </div>
            </div>
            <span class="badge ${badgeClass} rounded-pill">
                ${statusText}
            </span>
        </li>
    `;

    logList.insertAdjacentHTML('afterbegin', itemHTML);
    if (logList.children.length > 5) {
        logList.removeChild(logList.lastElementChild);
    }
}

// --- MULAI KAMERA ---
html5QrCode.start(
    { facingMode: "environment" }, 
    config,
    qrCodeSuccessCallback
).then(() => {
    // BERHASIL: Kamera nyala -> Sembunyikan Placeholder
    const placeholder = document.getElementById('camera-placeholder');
    if (placeholder) {
        placeholder.style.display = 'none'; // HILANGKAN ICON LOADING
    }
}).catch(err => {
    // GAGAL: Tampilkan pesan error di placeholder
    console.log("Kamera error: ", err);
    const placeholder = document.getElementById('camera-placeholder');
    if (placeholder) {
        placeholder.innerHTML = '<p class="text-danger text-center mt-5 fw-bold">Gagal akses kamera.<br>Pastikan izin diberikan & gunakan HTTPS.</p>';
    }
});
