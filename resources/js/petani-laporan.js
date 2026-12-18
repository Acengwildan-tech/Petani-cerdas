function getLaporanConfig() {
    const root = document.getElementById('log-aktivitas-section');
    return {
        hasLaporanAccess: root?.dataset.hasLaporanAccess === 'true',
    };
}

function hitungRingkasanLog() {
    const baris = document.querySelectorAll('#tabelLogBody tr:not(.hidden)');
    let jumlahPenyiraman = 0;
    let jumlahPestisida = 0;
    let totalKelembapan = 0;
    let jumlahSampel = 0;

    baris.forEach((tr) => {
        if (tr.dataset.saluran === 'Selang 1') jumlahPenyiraman++;
        if (tr.dataset.saluran === 'Selang 2') jumlahPestisida++;

        const cellKelembapan = tr.children[4];
        if (cellKelembapan) {
            const angka = cellKelembapan.textContent.match(/\d+/g);
            if (angka && angka.length > 0) {
                angka.forEach((val) => {
                    totalKelembapan += parseInt(val, 10);
                    jumlahSampel++;
                });
            }
        }
    });

    const statPenyiraman = document.getElementById('stat-penyiraman');
    const statPestisida = document.getElementById('stat-pestisida');
    const statKelembapan = document.getElementById('stat-kelembapan');
    const statPanen = document.getElementById('stat-panen');

    if (statPenyiraman) statPenyiraman.textContent = `${jumlahPenyiraman} Kali`;
    if (statPestisida) statPestisida.textContent = `${jumlahPestisida} Kali`;
    const rataRata = jumlahSampel > 0 ? Math.round(totalKelembapan / jumlahSampel) : 0;
    if (statKelembapan) statKelembapan.textContent = `${rataRata}%`;

    let totalPanenKg = 0;
    document.querySelectorAll('#tabelPanenBody tr').forEach((tr) => {
        const hasil = parseFloat(tr.dataset.hasil || '0');
        if (!isNaN(hasil)) totalPanenKg += hasil;
    });
    if (statPanen) statPanen.textContent = `${totalPanenKg.toLocaleString('id-ID')} kg`;
}

function filterLog() {
    const { hasLaporanAccess } = getLaporanConfig();
    if (!hasLaporanAccess) return;
    const nilai = document.getElementById('filterSaluran').value;
    const baris = document.querySelectorAll('#tabelLogBody tr');
    baris.forEach((tr) => {
        if (nilai === '' || tr.dataset.saluran === nilai) {
            tr.classList.remove('hidden');
        } else {
            tr.classList.add('hidden');
        }
    });
    hitungRingkasanLog();
}

document.addEventListener('DOMContentLoaded', hitungRingkasanLog);

window.hitungRingkasanLog = hitungRingkasanLog;
window.filterLog = filterLog;
