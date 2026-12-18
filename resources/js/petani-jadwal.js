const jadwalRoot = document.getElementById('jadwalApp');
const jadwalData = jadwalRoot ? JSON.parse(jadwalRoot.dataset.jadwal || '[]') : [];
const komoditasConfig = jadwalRoot ? JSON.parse(jadwalRoot.dataset.komoditas || '{}') : {};
const isFreeTrial = jadwalRoot?.dataset.freeTrial === 'true';
const storeJadwalUrl = jadwalRoot?.dataset.storeUrl || '';
const updateJadwalUrl = jadwalRoot?.dataset.updateUrl || '';
const destroyJadwalUrl = jadwalRoot?.dataset.destroyUrl || '';
let isSavingJadwal = false;

function parseLocalDate(dateStr) {
    if (!dateStr || typeof dateStr !== 'string') return null;
    const parts = dateStr.split('-').map(Number);
    if (parts.length !== 3 || parts.some(isNaN)) return null;
    return new Date(parts[0], parts[1] - 1, parts[2]);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function cekDanBukaModalTambah() {
    const aktifCount = jadwalData.filter((d) => d.status !== 'dipanen').length;
    if (isFreeTrial && aktifCount >= 2) {
        const modalKuota = document.getElementById('modalKuota');
        modalKuota.classList.remove('hidden');
        modalKuota.classList.add('flex');
        return;
    }
    bukaModalTambah();
}

function tutupModalKuota() {
    const modalKuota = document.getElementById('modalKuota');
    modalKuota.classList.add('hidden');
    modalKuota.classList.remove('flex');
}

function bukaModalTambah() {
    document.getElementById('modalTitle').textContent = 'Tambah Jadwal Tanam Baru';
    document.getElementById('editId').value = '';
    document.getElementById('formAction').value = 'store';
    document.getElementById('formJadwal').reset();
    document.getElementById('inputTglPupuk').value = '';
    document.getElementById('inputJenisPupuk').value = '';
    document.getElementById('inputFaseLabel').value = '';
    document.getElementById('inputPemupukanDetail').value = '';
    document.getElementById('inputPenyemprotanDetail').value = '';
    document.getElementById('inputFaseDetail').value = '';
    document.getElementById('infoPanen').textContent = 'Pilih komoditas & tanggal tanam terlebih dahulu';

    document.getElementById('sectionPemupukan').style.display = 'none';
    document.getElementById('sectionPenyemprotan').style.display = 'none';
    document.getElementById('sectionFase').style.display = 'none';

    const modal = document.getElementById('modalJadwal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function bukaModalEdit(id) {
    const item = jadwalData.find((d) => d.id === id);
    if (!item) return;

    document.getElementById('modalTitle').textContent = 'Ubah Jadwal Tanam';
    document.getElementById('editId').value = item.id;
    document.getElementById('formAction').value = 'update';
    document.getElementById('inputKomoditas').value = item.komoditas;
    document.getElementById('inputBlok').value = item.blok;
    document.getElementById('inputTglTanam').value = item.tgl_tanam;
    document.getElementById('inputTglPupuk').value = item.tgl_pupuk;
    document.getElementById('inputJenisPupuk').value = item.jenis_pupuk;
    document.getElementById('inputTglPanen').value = item.tgl_panen;
    document.getElementById('inputFaseLabel').value = item.fase_label;

    const config = komoditasConfig[item.komoditas];
    const tglTanamDate = parseLocalDate(item.tgl_tanam);

    if (config && tglTanamDate) {
        document.getElementById('infoPanen').textContent = `${config.ikon} ${config.nama}: Panen ~${config.durasi_panen_hari} hari setelah tanam`;
    } else {
        document.getElementById('infoPanen').textContent = 'Estimasi tanggal panen';
    }

    if (Array.isArray(item.pemupukan_detail) && item.pemupukan_detail.length > 0) {
        renderPemupukanEntries(item.pemupukan_detail);
        document.getElementById('sectionPemupukan').style.display = 'block';
    } else if (config && tglTanamDate) {
        generatePemupukan(config.pemupukan, tglTanamDate);
        document.getElementById('sectionPemupukan').style.display = 'block';
    } else {
        document.getElementById('sectionPemupukan').style.display = 'none';
        document.getElementById('inputPemupukanDetail').value = '';
    }

    if (Array.isArray(item.penyemprotan_detail) && item.penyemprotan_detail.length > 0) {
        renderPenyemprotanEntries(item.penyemprotan_detail);
        document.getElementById('sectionPenyemprotan').style.display = 'block';
    } else if (config && tglTanamDate) {
        generatePenyemprotan(config.penyemprotan, tglTanamDate);
        document.getElementById('sectionPenyemprotan').style.display = 'block';
    } else {
        document.getElementById('sectionPenyemprotan').style.display = 'none';
        document.getElementById('inputPenyemprotanDetail').value = '';
    }

    if (Array.isArray(item.fase_detail) && item.fase_detail.length > 0) {
        renderFaseEntries(item.fase_detail, item.fase_label);
        document.getElementById('sectionFase').style.display = 'block';
    } else if (config && tglTanamDate) {
        generateFase(config.fase, tglTanamDate, item.fase_label);
        document.getElementById('sectionFase').style.display = 'block';
    } else {
        document.getElementById('sectionFase').style.display = 'none';
        document.getElementById('inputFaseDetail').value = '';
    }

    document.getElementById('inputTglPupuk').value = item.tgl_pupuk;
    document.getElementById('inputJenisPupuk').value = item.jenis_pupuk;
    document.getElementById('inputFaseLabel').value = item.fase_label;

    const modal = document.getElementById('modalJadwal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModal() {
    const modal = document.getElementById('modalJadwal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function isiOtomatisJadwal() {
    const komoditasKey = document.getElementById('inputKomoditas').value;
    const tglTanam = document.getElementById('inputTglTanam').value;
    const tglTanamDate = parseLocalDate(tglTanam);

    if (!komoditasKey || !tglTanamDate) {
        document.getElementById('inputTglPanen').value = '';
        document.getElementById('infoPanen').textContent = 'Pilih komoditas & tanggal tanam terlebih dahulu';
        document.getElementById('sectionPemupukan').style.display = 'none';
        document.getElementById('sectionPenyemprotan').style.display = 'none';
        document.getElementById('sectionFase').style.display = 'none';
        return;
    }

    const config = komoditasConfig[komoditasKey];
    if (!config) return;

    const tglPanenDate = new Date(tglTanamDate.getTime());
    tglPanenDate.setDate(tglTanamDate.getDate() + config.durasi_panen_hari);
    document.getElementById('inputTglPanen').value = formatDateInput(tglPanenDate);
    document.getElementById('infoPanen').textContent = `${config.ikon} ${config.nama}: Panen ~${config.durasi_panen_hari} hari setelah tanam`;

    generatePemupukan(config.pemupukan || [], tglTanamDate);
    document.getElementById('sectionPemupukan').style.display = 'block';

    generatePenyemprotan(config.penyemprotan || [], tglTanamDate);
    document.getElementById('sectionPenyemprotan').style.display = 'block';

    generateFase(config.fase || {}, tglTanamDate);
    document.getElementById('sectionFase').style.display = 'block';
}

function generatePemupukan(pemupukanList, tglTanamDate) {
    const entries = pemupukanList.map((pupuk) => {
        const tglPupuk = new Date(tglTanamDate.getTime());
        tglPupuk.setDate(tglTanamDate.getDate() + pupuk.hst);
        return {
            hst: pupuk.hst,
            tgl: formatDateInput(tglPupuk),
            jenis: pupuk.jenis,
            dosis: pupuk.dosis,
            catatan: pupuk.catatan || '',
        };
    });

    renderPemupukanEntries(entries);
}

function renderPemupukanEntries(entries) {
    const container = document.getElementById('daftarPemupukan');
    container.innerHTML = '';

    entries.forEach((pupuk, index) => {
        const div = document.createElement('div');
        div.className = 'bg-amber-50/50 border border-amber-200 rounded-lg p-3';
        div.dataset.hst = pupuk.hst ?? '';
        div.dataset.catatan = pupuk.catatan ?? '';
        div.innerHTML = `
            <div class="flex items-start gap-2">
                <span class="w-5 h-5 flex-shrink-0 mt-0.5 text-amber-700 font-bold text-xs">${index + 1}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <input type="date" class="pupuk-tgl px-2 py-1 text-xs border border-amber-300 rounded bg-white" value="${escapeHtml(pupuk.tgl)}" data-index="${index}">
                        <input type="text" class="pupuk-jenis px-2 py-1 text-xs border border-amber-300 rounded bg-white flex-1 min-w-[120px]" value="${escapeHtml(pupuk.jenis)}" data-index="${index}">
                        <input type="text" class="pupuk-dosis px-2 py-1 text-xs border border-amber-300 rounded bg-white w-[80px]" value="${escapeHtml(pupuk.dosis)}" data-index="${index}">
                    </div>
                    <p class="text-[10px] text-amber-700 mt-1">${escapeHtml(pupuk.catatan)}</p>
                </div>
            </div>
        `;
        container.appendChild(div);
    });

    container.querySelectorAll('input').forEach((input) => {
        input.addEventListener('change', updatePemupukanDetail);
    });

    updatePemupukanDetail();
}

function updatePemupukanDetail() {
    const pemupukanDetail = [];
    document.querySelectorAll('#daftarPemupukan > div').forEach((div) => {
        const tgl = div.querySelector('.pupuk-tgl')?.value || '';
        const jenis = div.querySelector('.pupuk-jenis')?.value || '';
        const dosis = div.querySelector('.pupuk-dosis')?.value || '';
        const hstRaw = div.dataset.hst;
        pemupukanDetail.push({
            hst: hstRaw !== '' ? Number(hstRaw) : null,
            tgl,
            jenis,
            dosis,
            catatan: div.dataset.catatan || '',
        });
    });

    document.getElementById('inputPemupukanDetail').value = JSON.stringify(pemupukanDetail);

    if (pemupukanDetail.length > 0) {
        document.getElementById('inputTglPupuk').value = pemupukanDetail[0].tgl;
        document.getElementById('inputJenisPupuk').value = pemupukanDetail[0].jenis;
    }
}

function generatePenyemprotan(penyemprotanList, tglTanamDate) {
    const entries = penyemprotanList.map((semprot) => {
        const tglSemprot = new Date(tglTanamDate.getTime());
        tglSemprot.setDate(tglTanamDate.getDate() + semprot.hst);
        return {
            hst: semprot.hst,
            tgl: formatDateInput(tglSemprot),
            jenis: semprot.jenis,
            target: semprot.target || '',
            catatan: semprot.catatan || '',
        };
    });

    renderPenyemprotanEntries(entries);
}

function renderPenyemprotanEntries(entries) {
    const container = document.getElementById('daftarPenyemprotan');
    container.innerHTML = '';

    entries.forEach((semprot, index) => {
        const div = document.createElement('div');
        div.className = 'bg-red-50/50 border border-red-200 rounded-lg p-3';
        div.dataset.hst = semprot.hst ?? '';
        div.dataset.target = semprot.target ?? '';
        div.dataset.catatan = semprot.catatan ?? '';
        div.innerHTML = `
            <div class="flex items-start gap-2">
                <span class="w-5 h-5 flex-shrink-0 mt-0.5 text-red-700 font-bold text-xs">${index + 1}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <input type="date" class="semprot-tgl px-2 py-1 text-xs border border-red-300 rounded bg-white" value="${escapeHtml(semprot.tgl)}" data-index="${index}">
                        <input type="text" class="semprot-jenis px-2 py-1 text-xs border border-red-300 rounded bg-white flex-1 min-w-[130px]" value="${escapeHtml(semprot.jenis)}" data-index="${index}">
                    </div>
                    <div class="flex items-center gap-2 flex-wrap mt-1">
                        <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[10px]">${escapeHtml(semprot.target)}</span>
                        <span class="text-[10px] text-red-700">${escapeHtml(semprot.catatan)}</span>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(div);
    });

    container.querySelectorAll('input').forEach((input) => {
        input.addEventListener('change', updatePenyemprotanDetail);
    });

    updatePenyemprotanDetail();
}

function updatePenyemprotanDetail() {
    const penyemprotanDetail = [];
    document.querySelectorAll('#daftarPenyemprotan > div').forEach((div) => {
        const tgl = div.querySelector('.semprot-tgl')?.value || '';
        const jenis = div.querySelector('.semprot-jenis')?.value || '';
        const hstRaw = div.dataset.hst;
        penyemprotanDetail.push({
            hst: hstRaw !== '' ? Number(hstRaw) : null,
            tgl,
            jenis,
            target: div.dataset.target || '',
            catatan: div.dataset.catatan || '',
        });
    });

    document.getElementById('inputPenyemprotanDetail').value = JSON.stringify(penyemprotanDetail);
}

function generateFase(faseObj, tglTanamDate, selectedLabel = '') {
    const entries = Object.entries(faseObj).map(([key, fase]) => {
        const tglMulai = new Date(tglTanamDate.getTime());
        tglMulai.setDate(tglTanamDate.getDate() + fase.mulai_hst - 1);

        const tglSelesai = new Date(tglTanamDate.getTime());
        tglSelesai.setDate(tglTanamDate.getDate() + fase.selesai_hst - 1);

        return {
            key,
            label: fase.label,
            mulai_hst: fase.mulai_hst,
            selesai_hst: fase.selesai_hst,
            tgl_mulai: formatDateInput(tglMulai),
            tgl_selesai: formatDateInput(tglSelesai),
        };
    });

    renderFaseEntries(entries, selectedLabel);
}

function renderFaseEntries(faseDetail, selectedLabel = '') {
    const container = document.getElementById('daftarFase');
    container.innerHTML = '';

    const hasMatch = faseDetail.some((f) => f.label === selectedLabel);

    faseDetail.forEach((fase, faseIndex) => {
        const isChecked = hasMatch ? fase.label === selectedLabel : faseIndex === 0;
        const div = document.createElement('div');
        div.className = 'bg-emerald-50/50 border border-emerald-200 rounded-lg p-3';
        div.innerHTML = `
            <div class="flex items-center gap-2">
                <input type="radio" name="fase_utama" value="${escapeHtml(fase.key)}" class="fase-radio text-emerald-600" ${isChecked ? 'checked' : ''} data-index="${faseIndex}">
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-emerald-800 text-xs">${escapeHtml(fase.label)}</span>
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded text-[10px]">${escapeHtml(fase.tgl_mulai)} - ${escapeHtml(fase.tgl_selesai)}</span>
                    </div>
                    <p class="text-[10px] text-emerald-700 mt-0.5">HST ${escapeHtml(String(fase.mulai_hst))} - ${escapeHtml(String(fase.selesai_hst))}</p>
                </div>
            </div>
        `;
        container.appendChild(div);
    });

    document.getElementById('inputFaseDetail').value = JSON.stringify(faseDetail);

    const checkedRadio = container.querySelector('.fase-radio:checked');
    if (checkedRadio) {
        const selected = faseDetail.find((f) => f.key === checkedRadio.value);
        if (selected) {
            document.getElementById('inputFaseLabel').value = selected.label;
        }
    }

    container.querySelectorAll('.fase-radio').forEach((radio) => {
        radio.addEventListener('change', function () {
            const selectedFase = faseDetail.find((f) => f.key === this.value);
            if (selectedFase) {
                document.getElementById('inputFaseLabel').value = selectedFase.label;
            }
        });
    });
}

function formatDateInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function parseJsonOrNull(value) {
    if (!value) return null;
    try {
        return JSON.parse(value);
    } catch (e) {
        return null;
    }
}

async function simpanJadwal(e) {
    e.preventDefault();
    if (isSavingJadwal) return;

    if (document.getElementById('sectionPemupukan').style.display !== 'none') {
        updatePemupukanDetail();
    }
    if (document.getElementById('sectionPenyemprotan').style.display !== 'none') {
        updatePenyemprotanDetail();
    }

    const editId = document.getElementById('editId').value;
    const action = document.getElementById('formAction').value;

    const payload = {
        komoditas: document.getElementById('inputKomoditas').value,
        blok: document.getElementById('inputBlok').value.trim(),
        tgl_tanam: document.getElementById('inputTglTanam').value,
        tgl_pupuk: document.getElementById('inputTglPupuk').value,
        jenis_pupuk: document.getElementById('inputJenisPupuk').value,
        tgl_panen: document.getElementById('inputTglPanen').value,
        fase_label: document.getElementById('inputFaseLabel').value,
        pemupukan_detail: parseJsonOrNull(document.getElementById('inputPemupukanDetail').value),
        penyemprotan_detail: parseJsonOrNull(document.getElementById('inputPenyemprotanDetail').value),
        fase_detail: parseJsonOrNull(document.getElementById('inputFaseDetail').value),
    };

    if (!payload.komoditas || !payload.blok || !payload.tgl_tanam || !payload.tgl_panen || !payload.tgl_pupuk || !payload.jenis_pupuk || !payload.fase_label) {
        alert('Harap pilih komoditas, isi blok lahan, dan pilih tanggal tanam terlebih dahulu.');
        return;
    }

    const url = action === 'update'
        ? updateJadwalUrl.replace(':id', editId)
        : storeJadwalUrl;

    const method = action === 'update' ? 'PUT' : 'POST';
    const submitBtn = document.getElementById('btnSimpanJadwal');

    isSavingJadwal = true;
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const contentType = response.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await response.json() : {};

        if (response.ok) {
            tutupModal();
            window.location.reload();
            return;
        }

        const firstValidationError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        alert(firstValidationError || data.message || 'Terjadi kesalahan saat menyimpan jadwal');
    } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan jaringan');
    } finally {
        isSavingJadwal = false;
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Jadwal';
        }
    }
}

async function hapusJadwal(id) {
    if (!confirm('Hapus jadwal tanam ini?')) return;

    try {
        const response = await fetch(destroyJadwalUrl.replace(':id', id), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json',
            },
        });

        const contentType = response.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await response.json() : {};

        if (response.ok) {
            window.location.reload();
        } else {
            alert(data.message || 'Terjadi kesalahan saat menghapus jadwal');
        }
    } catch (error) {
        console.error(error);
        alert('Terjadi kesalahan jaringan');
    }
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        tutupModal();
        tutupModalKuota();
    }
});

window.cekDanBukaModalTambah = cekDanBukaModalTambah;
window.tutupModalKuota = tutupModalKuota;
window.bukaModalTambah = bukaModalTambah;
window.bukaModalEdit = bukaModalEdit;
window.tutupModal = tutupModal;
window.isiOtomatisJadwal = isiOtomatisJadwal;
window.simpanJadwal = simpanJadwal;
window.hapusJadwal = hapusJadwal;
