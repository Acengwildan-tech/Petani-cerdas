<style>
.database-maintenance-panel { display: flex; flex-direction: column; gap: 24px; }
.maintenance-panel-header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding-bottom: 18px; border-bottom: 1px solid #f1f5f9; }
.maintenance-panel-header h2 { margin-bottom: 4px; font-size: 18px; font-weight: 700; color: #0f172a; }
.maintenance-panel-header .description { margin-bottom: 0; font-size: 13px; color: #64748b; }
.maintenance-status { display: inline-flex; align-items: center; gap: 7px; padding: 6px 14px; border-radius: 9999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.maintenance-status::before { content: ""; width: 8px; height: 8px; border-radius: 9999px; background: currentColor; }
.maintenance-status.connected { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.maintenance-status.disconnected { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.maintenance-warning { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 10px; font-size: 12px; font-weight: 500; }
.maintenance-summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; }
.maintenance-summary-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 18px; display: flex; flex-direction: column; gap: 6px; }
.maintenance-summary-item span { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
.maintenance-summary-item strong { font-size: 16px; font-weight: 800; color: #0f172a; word-break: break-word; }
.maintenance-action-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
@media (max-width: 900px) { .maintenance-action-grid { grid-template-columns: 1fr; } }
.maintenance-action-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04); }
.maintenance-action-card h3 { font-size: 14px; font-weight: 700; color: #0f172a; margin: 0; }
.maintenance-action-card p { font-size: 12px; line-height: 1.55; color: #64748b; margin: 0; flex: 1; }
.maintenance-label { display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 6px; }
.maintenance-form-row { display: flex; align-items: center; gap: 8px; }
.maintenance-form-row select { height: 38px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12px; font-family: inherit; background: #fff; color: #0f172a; }
.maintenance-button { display: inline-flex; align-items: center; justify-content: center; width: 100%; height: 38px; padding: 0 16px; border-radius: 9px; font-family: inherit; font-size: 12px; font-weight: 700; border: none; cursor: pointer; transition: 0.15s ease; white-space: nowrap; }
.maintenance-button.primary { background: #0b9444; color: #fff; box-shadow: 0 2px 6px rgba(11, 148, 68, 0.18); }
.maintenance-button.primary:hover { background: #097a38; }
.maintenance-button.warning { background: #f59e0b; color: #fff; width: auto; flex: 1; }
.maintenance-button.warning:hover { background: #d97706; }
.maintenance-button.secondary { background: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; }
.maintenance-button.secondary:hover { background: #ecfdf5; color: #047857; border-color: #6ee7b7; }
.maintenance-button.disabled, .maintenance-button:disabled { background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; cursor: not-allowed; box-shadow: none; }
.maintenance-history h3 { font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 12px; }
.maintenance-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
.maintenance-table { width: 100%; border-collapse: collapse; min-width: 640px; }
.maintenance-table thead { background: #f8fafc; }
.maintenance-table th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; border-bottom: 1px solid #e2e8f0; }
.maintenance-table td { padding: 12px 16px; font-size: 12px; color: #334155; border-bottom: 1px solid #f1f5f9; }
.maintenance-table tbody tr:last-child td { border-bottom: none; }
.maintenance-table tbody tr:hover { background: #f8fafc; }
.maintenance-empty { text-align: center; color: #94a3b8 !important; padding: 28px 16px !important; font-style: italic; }
</style>

<section class="content-box database-maintenance-panel">
    <div class="maintenance-panel-header">
        <div>
            <h2>Pemeliharaan Basis Data</h2>
            <p class="description">Pantau database dan jalankan pemeliharaan tanpa mengganggu laporan IoT.</p>
        </div>
        <span class="maintenance-status {{ ($databaseSummary['connected'] ?? false) ? 'connected' : 'disconnected' }}">
            {{ ($databaseSummary['connected'] ?? false) ? 'Database Terhubung' : 'Database Bermasalah' }}
        </span>
    </div>

    <div class="maintenance-summary-grid">
        <div class="maintenance-summary-item">
            <span>Nama Database</span>
            <strong>{{ $databaseSummary['database'] ?? 'Tidak tersedia' }}</strong>
        </div>
        <div class="maintenance-summary-item">
            <span>Jumlah Tabel</span>
            <strong>{{ isset($databaseSummary['table_count']) ? number_format($databaseSummary['table_count']) : 'Tidak tersedia' }}</strong>
        </div>
        <div class="maintenance-summary-item">
            <span>Estimasi Ukuran</span>
            <strong>{{ isset($databaseSummary['size_mb']) ? number_format($databaseSummary['size_mb'], 2, ',', '.') . ' MB' : 'Tidak tersedia' }}</strong>
        </div>
        <div class="maintenance-summary-item">
            <span>{{ $databaseSummary['data_rows_label'] ?? 'Data' }}</span>
            <strong>{{ isset($databaseSummary['data_rows']) ? number_format($databaseSummary['data_rows']) . ' baris' : 'Tidak tersedia' }}</strong>
        </div>
        <div class="maintenance-summary-item">
            <span>Cadangan Terakhir</span>
            <strong>{{ !empty($databaseSummary['latest_backup']) ? now()->setTimestamp($databaseSummary['latest_backup'])->format('d M Y, H:i') : 'Belum pernah dibuat' }}</strong>
        </div>
    </div>

    @unless (($databaseSummary['connected'] ?? false))
        <p class="maintenance-warning">Ringkasan database tidak dapat dimuat. Periksa koneksi database dan log aplikasi.</p>
    @endunless

    <div class="maintenance-action-grid">
        <div class="maintenance-action-card">
            <h3>Cadangan Basis Data</h3>
            <p>Buat dan unduh berkas SQL seluruh tabel serta datanya.</p>
            <form method="POST" action="{{ route('admin.maintenance.backup') }}">
                @csrf
                <button type="submit" class="maintenance-button primary">Backup &amp; Unduh SQL</button>
            </form>
        </div>

        <div class="maintenance-action-card">
            <h3>Pembersihan Log Lama</h3>
            @if (($databaseSummary['cleanup_targets'] ?? []) !== [])
                <p>Pilih batas umur log yang akan dihapus.</p>
                <form method="POST" action="{{ route('admin.maintenance.logs.clean') }}" onsubmit="return confirm('Yakin ingin menghapus log lama? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    <label class="maintenance-label" for="dashboardCleanupDays">Hapus data lebih lama dari</label>
                    <div class="maintenance-form-row">
                        <select id="dashboardCleanupDays" name="days">
                            <option value="30">30 hari</option>
                            <option value="60">60 hari</option>
                            <option value="90">90 hari</option>
                        </select>
                        <button type="submit" class="maintenance-button warning">Bersihkan Log Lama</button>
                    </div>
                </form>
            @else
                <p>Pembersihan dinonaktifkan karena tabel log monitoring/aktivitas yang didukung belum tersedia.</p>
                <button type="button" class="maintenance-button disabled" disabled>Bersihkan Log Lama</button>
            @endif
        </div>

        <div class="maintenance-action-card">
            <h3>Cache Sistem</h3>
            <p>Bersihkan cache tampilan, route, dan konfigurasi. Cache IoT tetap dipertahankan.</p>
            <form method="POST" action="{{ route('admin.maintenance.cache.clear') }}">
                @csrf
                <button type="submit" class="maintenance-button secondary">Bersihkan Cache Sistem</button>
            </form>
        </div>
    </div>

    <div class="maintenance-history">
        <h3>Riwayat Pemeliharaan</h3>
        <div class="maintenance-table-wrap">
            <table class="maintenance-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <th>Administrator</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($maintenanceLogs as $maintenanceLog)
                        <tr>
                            <td>{{ $maintenanceLog->created_at?->format('d M Y, H:i') }}</td>
                            <td>{{ $maintenanceLog->jenis_aksi }}</td>
                            <td>{{ $maintenanceLog->keterangan }}</td>
                            <td>{{ $maintenanceLog->admin->name ?? 'Akun tidak tersedia' }}</td>
                            <td>{{ $maintenanceLog->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="maintenance-empty">Belum ada riwayat pemeliharaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
