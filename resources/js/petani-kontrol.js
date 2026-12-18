const kontrolRoot = document.getElementById('kontrolIoTApp');
const hasIotAccess = kontrolRoot?.dataset.hasIotAccess === 'true';
const urlIotStatus = kontrolRoot?.dataset.iotStatusUrl || '';
const urlIotControl = kontrolRoot?.dataset.iotControlUrl || '';

let relay1Aktif = false;
let relay2Aktif = false;
let sedangKirimPerintah = false;
let sedangGeserSlider = false;
let chartInstance = null;

const dataGrafik = {
    '24jam': {
        labels: ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00', 'Sekarang'],
        kelembapan: [68, 64, 48, 72, 65, 47, 74, 66, 0],
        pompa: '3 Kali Penyiraman',
        pestisida: '1 Kali Siklus',
    },
    '7hari': {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Hari Ini'],
        kelembapan: [61, 58, 65, 63, 59, 64, 0],
        pompa: '18 Kali Penyiraman',
        pestisida: '2 Kali Siklus',
    },
};

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function initGrafik(rentang = '24jam') {
    const canvas = document.getElementById('grafikKelembapan');
    if (!canvas || typeof window.Chart === 'undefined') return;
    const ctx = canvas.getContext('2d');
    const dataset = dataGrafik[rentang];
    const batasBawah = parseInt(document.getElementById('slider-bawah').value, 10);
    const batasAtas = parseInt(document.getElementById('slider-atas').value, 10);

    if (chartInstance) {
        chartInstance.destroy();
    }

    chartInstance = new window.Chart(ctx, {
        type: 'line',
        data: {
            labels: dataset.labels,
            datasets: [
                {
                    label: 'Kelembapan Tanah (%)',
                    data: dataset.kelembapan,
                    borderColor: '#0b9444',
                    backgroundColor: 'rgba(11, 148, 68, 0.12)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointBackgroundColor: '#0b9444',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Batas Bawah (Pompa Nyala)',
                    data: dataset.labels.map(() => batasBawah),
                    borderColor: '#f59e0b',
                    borderWidth: 1.5,
                    borderDash: [6, 6],
                    pointRadius: 0,
                    fill: false,
                },
                {
                    label: 'Batas Atas (Pompa Mati)',
                    data: dataset.labels.map(() => batasAtas),
                    borderColor: '#3b82f6',
                    borderWidth: 1.5,
                    borderDash: [6, 6],
                    pointRadius: 0,
                    fill: false,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                    },
                },
            },
            scales: {
                y: {
                    min: 0,
                    max: 100,
                    ticks: {
                        callback: (value) => value + '%',
                        font: { family: 'Plus Jakarta Sans', size: 11 },
                        color: '#64748b',
                    },
                    grid: { color: '#f1f5f9' },
                },
                x: {
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', size: 11 },
                        color: '#64748b',
                    },
                    grid: { display: false },
                },
            },
        },
    });
}

function gantiRentangGrafik(rentang) {
    if (!hasIotAccess) return;
    const btn24 = document.getElementById('btn-24jam');
    const btn7 = document.getElementById('btn-7hari');

    if (rentang === '24jam') {
        btn24.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer';
        btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer';
    } else {
        btn7.className = 'px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#0b9444] text-white transition cursor-pointer';
        btn24.className = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer';
    }

    const ds = dataGrafik[rentang];
    document.getElementById('stat-pompa').textContent = ds.pompa;
    document.getElementById('stat-pestisida').textContent = ds.pestisida;
    initGrafik(rentang);
}

function updateThreshold() {
    if (!hasIotAccess) return;
    const bawahSlider = document.getElementById('slider-bawah');
    const atasSlider = document.getElementById('slider-atas');

    let bawah = parseInt(bawahSlider.value, 10);
    let atas = parseInt(atasSlider.value, 10);

    if (atas <= bawah + 5) {
        atas = bawah + 10;
        if (atas > 95) {
            atas = 95;
            bawah = 85;
            bawahSlider.value = bawah;
        }
        atasSlider.value = atas;
    }

    document.getElementById('label-bawah').textContent = bawah + '%';
    document.getElementById('label-atas').textContent = atas + '%';
    document.getElementById('desc-threshold').textContent = `Kanal 1 (Pin D1) • Aktif otomatis di bawah ${bawah}% s/d ${atas}%`;

    const targetIdealEl = document.getElementById('stat-target-ideal');
    if (targetIdealEl) {
        targetIdealEl.textContent = `Target Ideal (${bawah}% – ${atas}%)`;
    }

    if (chartInstance) {
        const len = chartInstance.data.labels.length;
        chartInstance.data.datasets[1].data = Array(len).fill(bawah);
        chartInstance.data.datasets[2].data = Array(len).fill(atas);
        chartInstance.update('none');
    }
}

async function simpanThreshold() {
    if (!hasIotAccess || sedangKirimPerintah) return;
    sedangGeserSlider = false;

    const bawah = parseInt(document.getElementById('slider-bawah').value, 10);
    const atas = parseInt(document.getElementById('slider-atas').value, 10);

    const berhasil = await kirimPerintahKontrol({
        batas_bawah: bawah,
        batas_atas: atas,
        mode_auto: 1,
    });

    if (berhasil) {
        document.getElementById('toggle-auto-kontrol').checked = true;
        const notif = document.getElementById('notif-threshold');
        notif.classList.remove('hidden');
        setTimeout(() => notif.classList.add('hidden'), 3000);
    }
}

async function muatStatusKontrolIoT() {
    if (!hasIotAccess || sedangKirimPerintah || !urlIotStatus) return;
    try {
        const tStart = performance.now();
        const res = await fetch(urlIotStatus, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        if (!res.ok) return;
        const data = await res.json();
        if (sedangKirimPerintah) return;

        const latency = Math.max(1, Math.round(performance.now() - tStart));

        const connDot = document.getElementById('kontrol-conn-dot');
        const connText = document.getElementById('kontrol-conn-text');
        const statusMcu = document.getElementById('status-mcu');
        const pingResult = document.getElementById('ping-result');

        if (data.online) {
            connDot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse';
            connText.textContent = 'ESP8622 (Online)';
            statusMcu.textContent = 'CONNECTED (IOT-KWL-001)';
            statusMcu.className = 'font-bold text-[#0b9444]';
        } else {
            connDot.className = 'w-2.5 h-2.5 rounded-full bg-rose-400';
            connText.textContent = 'ESP8622 (Offline)';
            statusMcu.textContent = 'OFFLINE (CEK NODEMCU)';
            statusMcu.className = 'font-bold text-rose-600';
        }

        pingResult.textContent = `Latensi server: ${latency} ms • ${data.last_seen ?? 'Baru saja'}`;

        if (!sedangGeserSlider && data.batas_bawah !== undefined && data.batas_atas !== undefined) {
            const srvBawah = Number(data.batas_bawah);
            const srvAtas = Number(data.batas_atas);
            if (!Number.isNaN(srvBawah) && !Number.isNaN(srvAtas)) {
                document.getElementById('slider-bawah').value = srvBawah;
                document.getElementById('slider-atas').value = srvAtas;
                updateThreshold();
            }
        }

        const moisture = Number(data.moisture ?? 0);
        const rawValue = Number(data.raw_value ?? 0);
        document.getElementById('kontrol-live-moisture').textContent = `Kelembapan Live: ${moisture}% (Raw: ${rawValue})`;
        document.getElementById('stat-rata').textContent = moisture + '%';

        dataGrafik['24jam'].kelembapan[dataGrafik['24jam'].kelembapan.length - 1] = moisture;
        dataGrafik['7hari'].kelembapan[dataGrafik['7hari'].kelembapan.length - 1] = moisture;
        if (chartInstance) {
            const ds = chartInstance.data.datasets[0].data;
            ds[ds.length - 1] = moisture;
            chartInstance.update('none');
        }

        document.getElementById('toggle-auto-kontrol').checked = Number(data.mode_auto) === 1;
        relay1Aktif = Number(data.relay_air) === 1;
        updateRelay1UI();

        relay2Aktif = Number(data.relay_pestisida) === 1;
        updateRelay2UI();
    } catch (err) {
        console.error('Gagal sinkronisasi kontrol IoT:', err);
    }
}

async function kirimPerintahKontrol(payload) {
    if (!hasIotAccess || !urlIotControl) return false;
    sedangKirimPerintah = true;

    const btn1 = document.getElementById('btn-relay-1');
    const btn2 = document.getElementById('btn-relay-2');
    const btnThreshold = document.getElementById('btn-simpan-threshold');
    const toggleAuto = document.getElementById('toggle-auto-kontrol');

    if (btn1) btn1.disabled = true;
    if (btn2) btn2.disabled = true;
    if (btnThreshold) btnThreshold.disabled = true;
    if (toggleAuto) toggleAuto.disabled = true;

    try {
        const res = await fetch(urlIotControl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        if (!res.ok) {
            const errText = await res.text();
            console.error('Gagal mengirim perintah kontrol:', res.status, errText);
            alert(`Gagal mengirim perintah ke server (HTTP ${res.status}). Coba muat ulang halaman.`);
            return false;
        }

        return true;
    } catch (err) {
        console.error('Error jaringan saat mengirim kontrol:', err);
        alert('Koneksi ke server Laravel terputus. Pastikan HP masih terhubung ke Wi-Fi SERVER_API.');
        return false;
    } finally {
        sedangKirimPerintah = false;
        if (btn1) btn1.disabled = false;
        if (btn2) btn2.disabled = false;
        if (btnThreshold) btnThreshold.disabled = false;
        if (toggleAuto) toggleAuto.disabled = false;
        await muatStatusKontrolIoT();
    }
}

function ujiPingPerangkat() {
    muatStatusKontrolIoT();
}

async function ubahModeOtomatis(isAuto) {
    if (!hasIotAccess || sedangKirimPerintah) return;
    const berhasil = await kirimPerintahKontrol({ mode_auto: isAuto ? 1 : 0 });
    if (!berhasil) {
        document.getElementById('toggle-auto-kontrol').checked = !isAuto;
    }
}

function updateRelay1UI() {
    const badge = document.getElementById('badge-relay-1');
    const btn = document.getElementById('btn-relay-1');

    if (relay1Aktif) {
        badge.textContent = 'MENYALA';
        badge.className = 'px-2.5 py-1 rounded-md bg-emerald-100 text-[#0b9444] text-[11px] font-bold shrink-0';
        btn.textContent = 'Matikan Pompa Air';
        btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
    } else {
        badge.textContent = 'MATI';
        badge.className = 'px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0';
        btn.textContent = 'Nyalakan Pompa Air (Manual Override)';
        btn.className = 'w-full py-2.5 px-4 bg-[#0b9444] hover:bg-[#097a38] text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
    }
}

async function toggleRelay1() {
    if (!hasIotAccess || sedangKirimPerintah) return;
    const targetStatus = !relay1Aktif;
    relay1Aktif = targetStatus;
    document.getElementById('toggle-auto-kontrol').checked = false;
    updateRelay1UI();

    const berhasil = await kirimPerintahKontrol({
        relay_air: targetStatus ? 1 : 0,
        mode_auto: 0,
    });

    if (!berhasil) {
        relay1Aktif = !targetStatus;
        updateRelay1UI();
    }
}

async function bukaModalRelay2() {
    if (!hasIotAccess || sedangKirimPerintah) return;
    if (relay2Aktif) {
        relay2Aktif = false;
        updateRelay2UI();
        const berhasil = await kirimPerintahKontrol({ relay_pestisida: 0 });
        if (!berhasil) {
            relay2Aktif = true;
            updateRelay2UI();
        }
        return;
    }
    const modal = document.getElementById('modal-relay-2');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModalRelay2() {
    const modal = document.getElementById('modal-relay-2');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

async function aktifkanRelay2() {
    if (!hasIotAccess || sedangKirimPerintah) return;
    tutupModalRelay2();
    relay2Aktif = true;
    updateRelay2UI();
    const berhasil = await kirimPerintahKontrol({ relay_pestisida: 1 });
    if (!berhasil) {
        relay2Aktif = false;
        updateRelay2UI();
    }
}

function updateRelay2UI() {
    const badge = document.getElementById('badge-relay-2');
    const btn = document.getElementById('btn-relay-2');

    if (relay2Aktif) {
        badge.textContent = 'MENYEMPROT';
        badge.className = 'px-2.5 py-1 rounded-md bg-amber-100 text-amber-700 text-[11px] font-bold shrink-0';
        btn.textContent = 'Hentikan Penyemprotan';
        btn.className = 'w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
    } else {
        badge.textContent = 'MATI';
        badge.className = 'px-2.5 py-1 rounded-md bg-slate-200/70 text-slate-600 text-[11px] font-bold shrink-0';
        btn.textContent = 'Semprot Pestisida Hama';
        btn.className = 'w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition shadow-2xs cursor-pointer';
    }
}

initGrafik('24jam');
if (hasIotAccess) {
    muatStatusKontrolIoT();
    setInterval(muatStatusKontrolIoT, 5000);
}

window.gantiRentangGrafik = gantiRentangGrafik;
window.updateThreshold = updateThreshold;
window.simpanThreshold = simpanThreshold;
window.ujiPingPerangkat = ujiPingPerangkat;
window.ubahModeOtomatis = ubahModeOtomatis;
window.toggleRelay1 = toggleRelay1;
window.bukaModalRelay2 = bukaModalRelay2;
window.tutupModalRelay2 = tutupModalRelay2;
window.aktifkanRelay2 = aktifkanRelay2;
