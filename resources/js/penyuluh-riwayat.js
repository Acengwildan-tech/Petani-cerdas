const modal = document.getElementById('modalRekomendasi');
const form = document.getElementById('formRekomendasi');
const storeUrl = modal?.dataset.storeUrl || '';
const updateUrlTemplate = modal?.dataset.updateUrlTemplate || '';
const defaultTarget = modal?.dataset.defaultTarget || '';

function ensureSelectOption(selectEl, value) {
    if (!selectEl || !value) return;
    const exists = Array.from(selectEl.options).some((opt) => opt.value === value);
    if (!exists) {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = value;
        selectEl.appendChild(option);
    }
    selectEl.value = value;
}

function bukaModalTambah() {
    if (!modal || !form) return;
    document.getElementById('modalTitle').innerText = 'Kirim Catatan & Anjuran Baru';
    document.getElementById('btnSubmitModal').innerText = 'Kirim ke Petani';
    document.getElementById('editId').value = '';
    document.getElementById('formMethod').value = 'POST';
    ensureSelectOption(document.getElementById('inputTarget'), defaultTarget);
    document.getElementById('inputKategori').selectedIndex = 0;
    document.getElementById('inputPesan').value = '';
    form.action = storeUrl;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function bukaModalEdit(button) {
    if (!modal || !form) return;
    const { id, target, kategori, pesan } = button.dataset;

    document.getElementById('modalTitle').innerText = 'Edit Catatan Penyuluh';
    document.getElementById('btnSubmitModal').innerText = 'Simpan Perubahan';
    document.getElementById('editId').value = id;
    document.getElementById('formMethod').value = 'PUT';

    ensureSelectOption(document.getElementById('inputTarget'), target);
    ensureSelectOption(document.getElementById('inputKategori'), kategori);
    document.getElementById('inputPesan').value = pesan || '';
    form.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(id));

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function tutupModal() {
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

window.bukaModalTambah = bukaModalTambah;
window.bukaModalEdit = bukaModalEdit;
window.tutupModal = tutupModal;
