<!DOCTYPE html>
<?php require_once '../../config/database.php'; ?>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Mode Cepat</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        /* --- CUSTOM STYLE MONOKROM --- */
        
        /* Wadah Kamera */
        #reader {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            background-color: #000;
            min-height: 300px; /* Pastikan tinggi minimal ada */
        }
        
        /* Select Mode yang Elegan */
        .mode-select {
            border: 2px solid #e4e4e7;
            padding: 0.8rem;
            background-color: #fff;
            color: #18181b;
        }
        .mode-select:focus {
            border-color: #18181b; /* Fokus jadi hitam */
            box-shadow: none;
        }

        /* Indikator Status (Pill) */
        .status-indicator {
            height: 10px; width: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        .status-active { background-color: #ef4444; box-shadow: 0 0 8px #ef4444; }
        .status-idle { background-color: #71717a; }

        /* Log List Styling */
        .log-item {
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }
        .log-success { border-left-color: #18181b; background-color: #fafafa; }
        .log-error { border-left-color: #ef4444; background-color: #fef2f2; }
    </style>
</head>
<body class="bg-light">

    <?php include __DIR__ . '/../layouts/navbar.php'; ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            
            <div class="col-md-6 col-lg-5 mb-4">
                
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-4">
                        <label class="form-label fw-bold text-secondary text-uppercase small mb-2">
                            <i class="fas fa-sliders-h me-1"></i> Mode Aksi Scanner
                        </label>
                        
                        <div class="position-relative">
                            <select class="form-select mode-select w-100" id="modeSelector">
                                <option value="manual" selected>Mode Baca (Info Detail)</option>
                                <option disabled>──────────</option>
                                <option value="KB">Set: Kondisi Baik</option>
                                <option value="RR">Set: Rusak Ringan</option>
                                <option value="RB">Set: Rusak Berat</option>
                            </select>
                            <div class="position-absolute top-50 end-0 translate-middle-y me-3 pe-none">
                                <i class="fas fa-chevron-down text-muted"></i>
                            </div>
                        </div>

                        <div class="mt-3 p-3 rounded bg-light border text-center" id="modeAlert">
                            <div class="text-dark fw-medium" id="modeInfo">
                                <i class="fas fa-info-circle me-1"></i> Arahkan kamera ke QR Code.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm overflow-hidden bg-dark">
                    <div class="card-header bg-dark text-white border-0 d-flex justify-content-between align-items-center py-2 px-3">
                        <small class="fw-bold"><i class="fas fa-video me-2"></i>KAMERA AKTIF</small>
                        
                        <span class="badge bg-danger animate__animated animate__flash animate__infinite" id="recBadge" style="display:none;">
                            <span class="status-indicator bg-white"></span>REC
                        </span>
                    </div>
                    
                    <div class="position-relative">
                        <div id="reader"></div>
                    </div>
                </div>

            </div>

            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-history me-2 text-secondary"></i> Riwayat Sesi Ini
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush" id="scanLog">
                            <li class="list-group-item text-center py-5 text-muted" id="emptyLog">
                                <i class="fas fa-qrcode fa-2x mb-2 opacity-25"></i><br>
                                <small>Belum ada item yang discan.</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        // --- 1. SETUP LOGIKA UI ---
        const selector = document.getElementById('modeSelector');
        const modeInfo = document.getElementById('modeInfo');
        const modeAlert = document.getElementById('modeAlert'); 
        const recBadge = document.getElementById('recBadge');

        selector.addEventListener('change', function() {
            const val = this.value;
            recBadge.style.display = 'none';
            modeAlert.className = 'mt-3 p-3 rounded border text-center';

            switch(val) {
                case 'manual':
                    modeAlert.classList.add('bg-light', 'border-light');
                    modeInfo.innerHTML = '<i class="fas fa-search me-1"></i> Mode Baca: Membuka detail aset.';
                    modeInfo.className = 'text-dark fw-medium';
                    break;
                case 'KB':
                    modeAlert.classList.add('bg-dark', 'text-white');
                    modeInfo.innerHTML = '<i class="fas fa-bolt me-1"></i> <b>AUTO UPDATE:</b> Ubah status jadi <b>BAIK</b>.';
                    modeInfo.className = 'text-white fw-bold';
                    recBadge.style.display = 'inline-block';
                    break;
                case 'RR':
                    modeAlert.classList.add('bg-dark', 'text-white'); 
                    modeInfo.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> <b>AUTO UPDATE:</b> Ubah status jadi <b>RUSAK RINGAN</b>.';
                    modeInfo.className = 'text-white fw-bold';
                    recBadge.style.display = 'inline-block';
                    break;
                case 'RB':
                    modeAlert.classList.add('bg-dark', 'text-white', 'border-danger'); 
                    modeInfo.innerHTML = '<i class="fas fa-times-circle me-1 text-danger"></i> <b>AUTO UPDATE:</b> Ubah status jadi <b>RUSAK BERAT</b>.';
                    modeInfo.className = 'text-white fw-bold';
                    recBadge.style.display = 'inline-block';
                    break;
            }
        });

        // --- 2. SETUP KAMERA & SCANNER ---
        
        const beepSound = new Audio("../../assets/audio/beep.mp3");
        function playScanSound() {
            beepSound.currentTime = 0;
            beepSound.play().catch(e => console.log("Audio play blocked"));
        }

        const html5QrCode = new Html5Qrcode("reader");
        let isProcessing = false; 

        const qrCodeSuccessCallback = (decodedText, decodedResult) => {
            if (isProcessing) return; 
            isProcessing = true;

            playScanSound();

            const mode = selector.value;

            fetch('../../action/api_scan.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ qr_code: decodedText, mode: mode })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && mode === 'manual') {
                    if (data.data.id_aset) {
                        window.location.href = 'aset-tetap/detail.php?id=' + data.data.id_aset;
                    } else {
                        alert('Barang tidak ditemukan di database.');
                        isProcessing = false;
                    }
                    return; 
                }
                addLogUI(data, mode);
            })
            .catch(err => console.error(err))
            .finally(() => {
                if(mode !== 'manual') {
                    setTimeout(() => { isProcessing = false; }, 2000);
                }
            });
        };

        function addLogUI(response, mode) {
            const logList = document.getElementById('scanLog');
            const emptyMsg = document.getElementById('emptyLog');
            if(emptyMsg) emptyMsg.remove();

            let iconClass = 'fa-box';
            let statusText = 'Info';
            let itemClass = 'log-success';

            if (response.status === 'success') {
                if (response.action === 'update') {
                    if (mode === 'KB') { statusText = 'Set BAIK'; iconClass = 'fa-check'; }
                    if (mode === 'RR') { statusText = 'Set RR'; iconClass = 'fa-wrench'; }
                    if (mode === 'RB') { statusText = 'Set RB'; iconClass = 'fa-times'; }
                } else {
                    statusText = 'Dibaca'; iconClass = 'fa-eye';
                }
            } else {
                itemClass = 'log-error';
                statusText = 'Gagal'; iconClass = 'fa-exclamation';
            }

            const namaBarang = response.data ? response.data.nama_barang : 'Tidak Dikenal';
            const kodeBarang = response.data ? response.data.kode_barang : response.message;

            const itemHTML = `
                <li class="list-group-item log-item ${itemClass} d-flex justify-content-between align-items-center animate__animated animate__fadeInDown">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div class="bg-white border rounded p-2 me-3 text-dark">
                            <i class="fas ${iconClass}"></i>
                        </div>
                        <div class="text-truncate">
                            <span class="fw-bold d-block text-dark text-truncate" style="max-width: 150px;">${namaBarang}</span>
                            <small class="text-muted" style="font-size:0.75em;">${kodeBarang}</small>
                        </div>
                    </div>
                    <span class="badge bg-dark rounded-pill fw-normal">
                        ${statusText}
                    </span>
                </li>
            `;

            logList.insertAdjacentHTML('afterbegin', itemHTML);
            
            if (logList.children.length > 5) {
                logList.removeChild(logList.lastElementChild);
            }
        }

        // Mulai Kamera
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback)
        .catch(err => {
            console.log("Error Kamera: ", err);
            alert("Gagal akses kamera: " + err);
        });

    </script>
</body>
</html>