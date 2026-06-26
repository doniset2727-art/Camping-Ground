@extends('layouts.admin.app')

@section('title', 'Pos Scanner Check-In')

@section('content')
<div class="p-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Pos Scanner <span class="text-emerald-500">Check-In</span></h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Arahkan kamera ke QR Code E-Ticket tamu untuk validasi.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Sisi Kiri: Area Kamera --}}
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col">
            <div class="bg-slate-900 rounded-2xl overflow-hidden relative flex items-center justify-center min-h-[400px]">
                <div id="reader" class="w-full h-full"></div>
                
                <div id="camera-loading" class="absolute text-center text-white z-0">
                    <i class="fas fa-camera text-4xl text-slate-600 mb-3 animate-pulse"></i>
                    <p class="text-sm font-bold tracking-widest text-slate-400">MEMULAI KAMERA...</p>
                </div>
            </div>
            <div class="mt-4 text-center">
                <button id="btn-switch-camera" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2 mx-auto">
                    <i class="fas fa-sync-alt"></i> Ganti Kamera (Depan/Belakang)
                </button>
            </div>
        </div>

        {{-- Sisi Kanan: Panel Hasil Scan --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex flex-col">
            <h2 class="text-xs font-black tracking-widest text-slate-400 uppercase mb-4">Status Validasi</h2>
            
            {{-- Pesan Menunggu --}}
            <div id="scan-waiting" class="flex-1 flex flex-col items-center justify-center text-center py-10">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                    <i class="fas fa-qrcode text-2xl text-slate-300"></i>
                </div>
                <p class="text-sm font-bold text-slate-500">Menunggu Hasil Scan...</p>
            </div>

            {{-- Pesan Sukses --}}
            <div id="scan-success" class="flex-1 flex flex-col items-center justify-center text-center py-6 hidden">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                    <i class="fas fa-check text-3xl text-emerald-500"></i>
                </div>
                <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight mb-0.5">Berhasil Masuk!</h3>
                <p id="guest-name" class="text-xs font-bold text-emerald-600 mb-3">-</p>
                
                <div class="w-full bg-slate-50 rounded-2xl p-4 text-left space-y-2">
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Detail Area</p>
                        <p id="camp-area" class="text-xs font-bold text-slate-800">-</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Jumlah Tamu</p>
                        <p id="guest-count" class="text-xs font-bold text-slate-800">-</p>
                    </div>

                    {{-- KOTAK PERLENGKAPAN SEWA --}}
                    <div class="pt-2 border-t border-slate-200/60">
                        <p class="text-[9px] font-black text-sky-500 uppercase tracking-widest mb-1">Barang Harus Diserahkan:</p>
                        <div id="equipment-box" class="text-xs font-bold text-slate-700 space-y-0.5"></div>
                    </div>
                </div>
                
                <button onclick="resetScanner()" class="mt-4 w-full bg-slate-900 text-white py-2.5 rounded-xl font-bold uppercase text-xs tracking-widest hover:bg-emerald-600 transition-colors">
                    Scan Tiket Selanjutnya
                </button>
            </div>

            {{-- Pesan Gagal --}}
            <div id="scan-error" class="flex-1 flex flex-col items-center justify-center text-center py-10 hidden">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-times text-4xl text-red-500"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight mb-1">Akses Ditolak</h3>
                <p id="error-message" class="text-xs font-bold text-red-500 bg-red-50 px-4 py-2 rounded-lg mt-2">-</p>
                
                <button onclick="resetScanner()" class="mt-6 w-full bg-slate-100 text-slate-600 py-3 rounded-xl font-bold uppercase text-xs tracking-widest hover:bg-slate-200 transition-colors">
                    Coba Scan Ulang
                </button>
            </div>
        </div>
    </div>

    {{-- TABEL LIVE HISTORY --}}
    <div class="mt-6 bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
        <h2 class="text-sm font-black text-slate-800 uppercase tracking-tight mb-4 flex items-center gap-2">
            <i class="fas fa-list-check text-emerald-500"></i> Riwayat Check-In Sesi Ini
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-100">
                        <th class="py-3 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu</th>
                        <th class="py-3 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Tamu</th>
                        <th class="py-3 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Area / Unit</th>
                        <th class="py-3 px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Jumlah</th>
                        <th class="py-3 px-4 text-[10px] font-black text-sky-500 uppercase tracking-widest">Alat Disewa</th>
                    </tr>
                </thead>
                <tbody id="live-history-body">
                    <tr id="empty-state-row">
                        <td colspan="5" class="py-6 text-center text-xs font-bold text-slate-400 italic">
                            Belum ada tamu yang di-scan pada sesi ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    let html5QrcodeScanner;
    let isProcessing = false;

    // 1. Gunakan Vanilla JS agar bebas dari error jQuery
    document.addEventListener("DOMContentLoaded", () => {
        loadTodayHistory();
        initScanner();
    });

    // 2. Fungsi Load History dengan Fetch API (Vanilla JS)
    function loadTodayHistory() {
        fetch("{{ route('admin.pos.history') }}")
            .then(response => response.json())
            .then(data => {
                let tbody = document.getElementById('live-history-body');
                tbody.innerHTML = ''; // Bersihkan isi tabel
                
                if (data.length === 0) {
                    tbody.innerHTML = '<tr id="empty-state-row"><td colspan="5" class="py-6 text-center text-xs font-bold text-slate-400 italic">Belum ada tamu yang di-scan pada sesi ini.</td></tr>';
                    return;
                }

                data.forEach(item => {
                    // Konversi Waktu
                    let dateObj = new Date(item.check_in_at);
                    let hours = String(dateObj.getHours()).padStart(2, '0');
                    let minutes = String(dateObj.getMinutes()).padStart(2, '0');
                    let timeString = `${hours}:${minutes} WIB`;

                    // LOGIKA KATEGORI (SINGLE SOURCE OF TRUTH)
                    let categoryName = (item.camping_ground && item.camping_ground.category) 
                                        ? item.camping_ground.category.toLowerCase() 
                                        : 'regular camp';

                    let eqText = '';
                    if (item.equipments && item.equipments.length > 0) {
                        eqText = `<span class="text-sky-600 font-bold">${item.equipments.map(e => e.name).join(', ')}</span>`;
                    } else {
                        if (categoryName === 'glamping luxe' || categoryName === 'explore slots') {
                            eqText = `<span class="text-emerald-600 font-bold">Fasilitas Unit</span>`;
                        } else {
                            eqText = `<span class="text-slate-300 italic">Pribadi</span>`;
                        }
                    }

                    // Format Nama
                    let guestName = 'Penjelajah';
                    if (item.user) {
                        guestName = item.user.first_name || item.user.name || 'Penjelajah';
                        if (item.user.last_name) {
                            guestName += ' ' + item.user.last_name;
                        }
                    } else if (item.guest_name) {
                        guestName = item.guest_name;
                    }

                    let campArea = item.camping_ground ? item.camping_ground.name : 'Open Space';

                    // Buat baris baru
                    let tr = document.createElement('tr');
                    tr.className = "border-b border-slate-50 hover:bg-slate-50 transition-colors";
                    tr.innerHTML = `
                        <td class="py-3 px-4 text-xs font-bold text-slate-500">${timeString}</td>
                        <td class="py-3 px-4 text-sm font-black text-slate-800 uppercase">${guestName}</td>
                        <td class="py-3 px-4 text-xs font-bold text-emerald-600">${campArea}</td>
                        <td class="py-3 px-4 text-xs font-bold text-slate-600">${item.guest_count} Orang</td>
                        <td class="py-3 px-4 text-xs">${eqText}</td>
                    `;
                    tbody.appendChild(tr);
                });
            })
            .catch(error => {
                console.error("Gagal memuat riwayat check-in:", error);
            });
    }

    // 3. Inisialisasi Kamera
    function initScanner() {
        const config = { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        html5QrcodeScanner = new Html5QrcodeScanner("reader", config, false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        
        // Sembunyikan loading setelah kamera mulai
        setTimeout(() => {
            let loader = document.getElementById('camera-loading');
            if (loader) loader.classList.add('hidden');
        }, 1000);
    }

    // 4. Proses Scan Berhasil
    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;
        isProcessing = true;
        html5QrcodeScanner.pause();

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch("{{ route('admin.pos.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ invoice_number: decodedText })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('scan-waiting').classList.add('hidden');
            
            if (data.success) {
                document.getElementById('scan-success').classList.remove('hidden');
                document.getElementById('guest-name').innerText = data.data.guest_name;
                document.getElementById('camp-area').innerText = data.data.camp_area;
                document.getElementById('guest-count').innerText = data.data.guests + ' Orang';
                
                // RENDER KOTAK PERLENGKAPAN
                const eqBox = document.getElementById('equipment-box');
                const categoryName = data.data.camp_category ? data.data.camp_category.toLowerCase() : 'regular camp';

                if (data.data.equipments && data.data.equipments.length > 0) {
                    eqBox.innerHTML = data.data.equipments.map(item => `
                        <div class="flex items-center text-sky-700 bg-sky-50/80 px-2 py-1 rounded-lg mb-1">
                            <i class="fas fa-box-open text-sky-500 mr-1.5"></i> <span class="ml-1">${item}</span>
                        </div>
                    `).join('');
                } else {
                    if (categoryName === 'glamping luxe' || categoryName === 'explore slots') {
                        eqBox.innerHTML = `<span class="text-emerald-600 font-bold"><i class="fas fa-check-circle mr-1"></i> Tenda/Cabin sudah termasuk di paket (${data.data.camp_category})</span>`;
                    } else {
                        eqBox.innerHTML = `<span class="text-slate-400 italic font-normal">- Membawa tenda/alat pribadi -</span>`;
                    }
                }

                // Langsung panggil ulang riwayat terbaru dari server
                loadTodayHistory();
                playBeep(true);
            } else {
                document.getElementById('scan-error').classList.remove('hidden');
                document.getElementById('error-message').innerText = data.message;
                playBeep(false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('scan-waiting').classList.add('hidden');
            document.getElementById('scan-error').classList.remove('hidden');
            document.getElementById('error-message').innerText = "Terjadi kesalahan koneksi ke server.";
            playBeep(false);
        });
    }

    function onScanFailure(error) {}

    function resetScanner() {
        document.getElementById('scan-success').classList.add('hidden');
        document.getElementById('scan-error').classList.add('hidden');
        document.getElementById('scan-waiting').classList.remove('hidden');
        isProcessing = false;
        html5QrcodeScanner.resume();
    }

    function playBeep(isSuccess) {
        const context = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = context.createOscillator();
        const gainNode = context.createGain();
        oscillator.connect(gainNode);
        gainNode.connect(context.destination);
        
        if (isSuccess) {
            oscillator.type = 'sine';
            oscillator.frequency.value = 800; 
            gainNode.gain.setValueAtTime(0.1, context.currentTime);
            oscillator.start();
            oscillator.stop(context.currentTime + 0.1);
        } else {
            oscillator.type = 'square';
            oscillator.frequency.value = 200; 
            gainNode.gain.setValueAtTime(0.1, context.currentTime);
            oscillator.start();
            oscillator.stop(context.currentTime + 0.3);
        }
    }
</script>

<style>
    #reader { border: none !important; }
    #reader__dashboard_section_csr { display: flex !important; flex-direction: column !important; align-items: center !important; gap: 12px !important; padding-top: 10px !important; }
    #reader__dashboard_section_csr span { color: white !important; font-size: 12px; margin-bottom: 4px; }
    #reader select { background-color: white !important; color: #0f172a !important; padding: 8px 12px !important; border-radius: 8px !important; border: 2px solid #cbd5e1 !important; font-size: 12px !important; font-weight: 600 !important; margin: 0 !important; cursor: pointer !important; outline: none !important; width: 100% !important; max-width: 300px !important; }
    #reader select:focus { border-color: #10b981 !important; }
    #reader option { color: #0f172a !important; background-color: white !important; font-weight: 600; }
    #reader button { background: #10b981 !important; color: white !important; border: none !important; padding: 10px 16px !important; border-radius: 8px !important; font-weight: 800 !important; cursor: pointer !important; font-size: 12px !important; transition: all 0.3s ease !important; width: 100% !important; max-width: 300px !important; margin: 0 !important; }
    #reader button:hover { background: #059669 !important; transform: translateY(-1px); }
</style>
@endsection