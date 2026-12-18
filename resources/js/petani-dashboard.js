const root = document.getElementById('petaniDashboardRoot');
const hasIoTAccess = root?.dataset.hasIotAccess === 'true';
const urlIotStatus = root?.dataset.iotStatusUrl || '';
const urlIotControl = root?.dataset.iotControlUrl || '';

let dashAirAktif = 0;
let dashPestAktif = 0;

async function muatDashboardIoT() {
    if (!hasIoTAccess || !urlIotStatus) return;
    try {
        const res = await fetch(urlIotStatus, {
            headers: { Accept: 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();

        const dotEl = document.getElementById('dash-iot-dot');
        const textEl = document.getElementById('dash-iot-text');
        if (dotEl && textEl) {
            dotEl.className = data.online
                ? 'w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse'
                : 'w-2.5 h-2.5 rounded-full bg-rose-400';
            textEl.textContent = data.online ? 'ESP8622 (Online)' : 'ESP8622 (Offline)';
        }

        document.getElementById('dash-moisture-val').textContent = data.moisture + '%';
        document.getElementById('dash-raw-val').textContent = '(Raw: ' + data.raw_value + ')';
        document.getElementById('dash-moisture-bar').style.width = data.moisture + '%';
        document.getElementById('dash-last-seen').textContent = data.last_seen;

        const statusEl = document.getElementById('dash-moisture-status');
        const barEl = document.getElementById('dash-moisture-bar');
        if (data.moisture < 50) {
            statusEl.textContent = 'Kering (Perlu Air)';
            statusEl.className = 'font-semibold text-amber-600';
            barEl.className = 'bg-amber-500 h-2 rounded-full transition-all duration-500';
        } else if (data.moisture <= 80) {
            statusEl.textContent = 'Ideal (Lembap)';
            statusEl.className = 'font-semibold text-emerald-600';
            barEl.className = 'bg-emerald-500 h-2 rounded-full transition-all duration-500';
        } else {
            statusEl.textContent = 'Basah';
            statusEl.className = 'font-semibold text-sky-600';
            barEl.className = 'bg-sky-500 h-2 rounded-full transition-all duration-500';
        }

        dashAirAktif = data.relay_air;
        document.getElementById('dash-air-text').textContent = dashAirAktif === 1 ? 'NYALA' : 'MATI';
        document.getElementById('dash-air-dot').className = dashAirAktif === 1
            ? 'w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping'
            : 'w-2.5 h-2.5 rounded-full bg-slate-400';
        document.getElementById('dash-mode-text').textContent = data.mode_auto === 1
            ? 'Mode Otomatis Sensor: AKTIF'
            : 'Mode Otomatis Sensor: MANUAL';
        document.getElementById('dash-btn-air').textContent = dashAirAktif === 1
            ? 'Matikan Manual'
            : 'Nyalakan Manual';

        dashPestAktif = data.relay_pestisida;
        document.getElementById('dash-pest-text').textContent = dashPestAktif === 1 ? 'NYALA' : 'MATI';
        document.getElementById('dash-pest-dot').className = dashPestAktif === 1
            ? 'w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping'
            : 'w-2.5 h-2.5 rounded-full bg-slate-400';
        document.getElementById('dash-btn-pest').textContent = dashPestAktif === 1
            ? 'Hentikan Semprot'
            : 'Semprot Pestisida';
    } catch (err) {
        console.error('Gagal memuat status IoT:', err);
    }
}

async function kirimPerintahDashboard(payload) {
    if (!hasIoTAccess || !urlIotControl) return;
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    await fetch(urlIotControl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
        body: JSON.stringify(payload),
    });
    muatDashboardIoT();
}

function dashToggleAir() {
    kirimPerintahDashboard({ relay_air: dashAirAktif === 1 ? 0 : 1 });
}

function dashTogglePest() {
    kirimPerintahDashboard({ relay_pestisida: dashPestAktif === 1 ? 0 : 1 });
}

function dashSetAuto() {
    kirimPerintahDashboard({ mode_auto: 1 });
}

if (hasIoTAccess) {
    muatDashboardIoT();
    setInterval(muatDashboardIoT, 3000);
}

window.dashToggleAir = dashToggleAir;
window.dashTogglePest = dashTogglePest;
window.dashSetAuto = dashSetAuto;
