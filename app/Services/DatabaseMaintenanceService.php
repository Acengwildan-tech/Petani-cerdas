<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PDO;
use RuntimeException;
use Throwable;

class DatabaseMaintenanceService
{
    private const CLEANABLE_LOG_TABLES = [
        'sensor_logs',
        'monitoring_logs',
        'iot_logs',
        'activity_logs',
        'log_aktivitas',
    ];

    private const LOG_DATE_COLUMNS = [
        'created_at',
        'logged_at',
        'recorded_at',
    ];

    /**
     * @return array{
     *     connected: bool,
     *     database: string|null,
     *     table_count: int|null,
     *     size_mb: float|null,
     *     data_rows: int|null,
     *     data_rows_label: string,
     *     latest_backup: int|null,
     *     cleanup_targets: array<int, array{table: string, date_column: string}>
     * }
     */
    public function overview(): array
    {
        try {
            $connection = DB::connection();
            $connection->getPdo();
            $database = $connection->getDatabaseName();

            if ($connection->getDriverName() === 'mysql') {
                $statistics = $connection->selectOne(
                    'SELECT COUNT(*) AS table_count, COALESCE(SUM(data_length + index_length), 0) AS size_bytes
                    FROM information_schema.TABLES
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = ?',
                    ['BASE TABLE']
                );
                $tableCount = (int) $statistics->table_count;
                $sizeMb = round(((int) $statistics->size_bytes) / 1024 / 1024, 2);
            } else {
                $tableCount = count(Schema::getTables());
                $sizeMb = null;
            }

            $cleanupTargets = $this->cleanupTargets();
            $hasMonitoringLogs = $cleanupTargets !== [];
            $dataRows = $hasMonitoringLogs
                ? array_sum(array_map(
                    static fn (array $target): int => DB::table($target['table'])->count(),
                    $cleanupTargets
                ))
                : $this->fallbackDataRows();

            return [
                'connected' => true,
                'database' => $database,
                'table_count' => $tableCount,
                'size_mb' => $sizeMb,
                'data_rows' => $dataRows,
                'data_rows_label' => $hasMonitoringLogs ? 'Baris log monitoring' : 'Pengguna & laporan IoT',
                'latest_backup' => $this->latestBackupTimestamp(),
                'cleanup_targets' => $cleanupTargets,
            ];
        } catch (Throwable $exception) {
            Log::error('Gagal membaca ringkasan pemeliharaan basis data.', [
                'exception' => $exception,
            ]);

            return [
                'connected' => false,
                'database' => null,
                'table_count' => null,
                'size_mb' => null,
                'data_rows' => null,
                'data_rows_label' => 'Data',
                'latest_backup' => null,
                'cleanup_targets' => [],
            ];
        }
    }

    /**
     * @return array{path: string, filename: string}
     */
    public function createBackup(): array
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'mysql') {
            throw new RuntimeException('Pencadangan SQL saat ini hanya mendukung basis data MySQL.');
        }

        $pdo = $connection->getPdo();
        $databaseName = preg_replace('/[^A-Za-z0-9_-]/', '_', $connection->getDatabaseName()) ?: 'database';
        $filename = 'backup_'.$databaseName.'_'.now()->format('Ymd_His').'.sql';
        $backupDirectory = Storage::disk('local')->path('backups');

        if (! is_dir($backupDirectory) && ! mkdir($backupDirectory, 0750, true) && ! is_dir($backupDirectory)) {
            throw new RuntimeException('Folder penyimpanan cadangan tidak dapat dibuat.');
        }

        $path = $backupDirectory.DIRECTORY_SEPARATOR.$filename;
        $suffix = 1;
        while (file_exists($path) || file_exists($path.'.partial')) {
            $filename = 'backup_'.$databaseName.'_'.now()->format('Ymd_His').'_'.$suffix.'.sql';
            $path = $backupDirectory.DIRECTORY_SEPARATOR.$filename;
            $suffix++;
        }
        $temporaryPath = $path.'.partial';
        $file = fopen($temporaryPath, 'xb');

        if ($file === false) {
            throw new RuntimeException('Berkas cadangan tidak dapat dibuat.');
        }

        $bufferedQueryAttribute = defined('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')
            ? constant('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')
            : null;
        $previousBufferedQuery = null;

        try {
            if ($bufferedQueryAttribute !== null) {
                $previousBufferedQuery = $pdo->getAttribute($bufferedQueryAttribute);
                $pdo->setAttribute($bufferedQueryAttribute, false);
            }

            $this->writeLine($file, '-- Cadangan basis data '.$connection->getDatabaseName());
            $this->writeLine($file, '-- Dibuat pada '.now()->toDateTimeString());
            $this->writeLine($file, 'SET NAMES utf8mb4;');
            $this->writeLine($file, 'SET FOREIGN_KEY_CHECKS=0;');
            $this->writeLine($file, '');

            $tablesStatement = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
            $tables = $tablesStatement->fetchAll(PDO::FETCH_NUM);
            $tablesStatement->closeCursor();

            foreach ($tables as $tableRow) {
                $table = (string) $tableRow[0];
                $quotedTable = $this->quoteIdentifier($table);
                $createStatement = $pdo->query('SHOW CREATE TABLE '.$quotedTable);
                $createRow = $createStatement->fetch(PDO::FETCH_NUM);
                $createStatement->closeCursor();

                if (! isset($createRow[1])) {
                    throw new RuntimeException('Struktur tabel '.$table.' tidak dapat dibaca.');
                }

                $this->writeLine($file, '-- Struktur tabel '.$table);
                $this->writeLine($file, 'DROP TABLE IF EXISTS '.$quotedTable.';');
                $this->writeLine($file, $createRow[1].';');

                $columnsStatement = $pdo->query('SHOW COLUMNS FROM '.$quotedTable);
                $columns = $columnsStatement->fetchAll(PDO::FETCH_ASSOC);
                $columnsStatement->closeCursor();
                $quotedColumns = array_map(
                    fn (array $column): string => $this->quoteIdentifier((string) $column['Field']),
                    $columns
                );
                $columnList = implode(', ', $quotedColumns);

                $rowsStatement = $pdo->query('SELECT * FROM '.$quotedTable);
                while (($row = $rowsStatement->fetch(PDO::FETCH_ASSOC)) !== false) {
                    $values = array_map(
                        fn (mixed $value): string => $this->quoteValue($pdo, $value),
                        array_values($row)
                    );
                    $this->writeLine(
                        $file,
                        'INSERT INTO '.$quotedTable.' ('.$columnList.') VALUES ('.implode(', ', $values).');'
                    );
                }
                $rowsStatement->closeCursor();
                $this->writeLine($file, '');
            }

            $this->writeLine($file, 'SET FOREIGN_KEY_CHECKS=1;');

            if (! fclose($file)) {
                throw new RuntimeException('Berkas cadangan tidak dapat ditutup dengan benar.');
            }
            $file = null;

            if (! rename($temporaryPath, $path)) {
                throw new RuntimeException('Berkas cadangan tidak dapat disimpan.');
            }

            return [
                'path' => $path,
                'filename' => $filename,
            ];
        } catch (Throwable $exception) {
            if (is_resource($file)) {
                fclose($file);
            }

            if (is_file($temporaryPath) && ! unlink($temporaryPath)) {
                Log::warning('Berkas sementara cadangan basis data tidak dapat dihapus.', [
                    'path' => $temporaryPath,
                ]);
            }

            throw $exception;
        } finally {
            if ($bufferedQueryAttribute !== null && $previousBufferedQuery !== null) {
                $pdo->setAttribute($bufferedQueryAttribute, $previousBufferedQuery);
            }
        }
    }

    public function cleanOldLogs(int $days): int
    {
        $targets = $this->cleanupTargets();

        if ($targets === []) {
            throw new RuntimeException('Tidak ada tabel log monitoring yang aman untuk dibersihkan.');
        }

        return DB::transaction(function () use ($targets, $days): int {
            $deletedRows = 0;
            $cutoff = now()->subDays($days);

            foreach ($targets as $target) {
                $deletedRows += DB::table($target['table'])
                    ->where($target['date_column'], '<', $cutoff)
                    ->delete();
            }

            return $deletedRows;
        });
    }

    /**
     * @return array<int, array{table: string, date_column: string}>
     */
    public function cleanupTargets(): array
    {
        $targets = [];

        foreach (self::CLEANABLE_LOG_TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach (self::LOG_DATE_COLUMNS as $dateColumn) {
                if (Schema::hasColumn($table, $dateColumn)) {
                    $targets[] = [
                        'table' => $table,
                        'date_column' => $dateColumn,
                    ];
                    break;
                }
            }
        }

        return $targets;
    }

    private function fallbackDataRows(): int
    {
        $userCount = Schema::hasTable('users') ? DB::table('users')->count() : 0;
        $problemCount = Schema::hasTable('iot_problems') ? DB::table('iot_problems')->count() : 0;

        return $userCount + $problemCount;
    }

    private function latestBackupTimestamp(): ?int
    {
        $files = Storage::disk('local')->files('backups');
        $backupFiles = array_filter(
            $files,
            static fn (string $file): bool => preg_match('/^backups\/backup_.+_\d{8}_\d{6}(?:_\d+)?\.sql$/', $file) === 1
        );

        if ($backupFiles === []) {
            return null;
        }

        $timestamps = array_map(
            static fn (string $file): int => Storage::disk('local')->lastModified($file),
            $backupFiles
        );

        return max($timestamps);
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`'.str_replace('`', '``', $identifier).'`';
    }

    private function quoteValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        $quotedValue = $pdo->quote((string) $value);

        if ($quotedValue === false) {
            throw new RuntimeException('Nilai data tidak dapat dikodekan ke dalam berkas SQL.');
        }

        return $quotedValue;
    }

    /**
     * @param  resource  $file
     */
    private function writeLine(mixed $file, string $line): void
    {
        $contents = $line.PHP_EOL;
        $length = strlen($contents);
        $written = 0;

        while ($written < $length) {
            $bytesWritten = fwrite($file, substr($contents, $written));

            if ($bytesWritten === false || $bytesWritten === 0) {
                throw new RuntimeException('Data cadangan tidak dapat ditulis ke berkas.');
            }

            $written += $bytesWritten;
        }
    }
}
