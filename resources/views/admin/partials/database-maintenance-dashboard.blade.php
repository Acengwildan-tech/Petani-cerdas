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
