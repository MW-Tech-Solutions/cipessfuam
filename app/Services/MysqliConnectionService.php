<?php

namespace App\Services;

use mysqli;
use RuntimeException;

/**
 * Native PHP MySQLi connection service for direct legacy portal data
 * import/export, prepared-statement queries, and administrative database
 * health diagnostics.
 */
class MysqliConnectionService
{
    private ?mysqli $connection = null;

    public function connect(): mysqli
    {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        if (! extension_loaded('mysqli')) {
            throw new RuntimeException('PHP mysqli extension is not enabled.');
        }

        mysqli_report(MYSQLI_REPORT_OFF);

        $host = (string) config('mysqli.host', '127.0.0.1');
        $port = (int) config('mysqli.port', 3306);
        $database = (string) config('mysqli.database', 'ipess_jostum_db');
        $username = (string) config('mysqli.username', 'root');
        $password = (string) config('mysqli.password', '');
        $charset = (string) config('mysqli.charset', 'utf8mb4');

        $conn = @mysqli_connect($host, $username, $password, $database, $port);

        if (! $conn) {
            throw new RuntimeException('MySQLi connection failed: ' . mysqli_connect_error());
        }

        if (! mysqli_set_charset($conn, $charset)) {
            mysqli_close($conn);
            throw new RuntimeException('Failed to set MySQLi charset to ' . $charset);
        }

        $this->connection = $conn;

        return $this->connection;
    }

    public function close(): void
    {
        if ($this->connection instanceof mysqli) {
            @mysqli_close($this->connection);
            $this->connection = null;
        }
    }

    public function __destruct()
    {
        $this->close();
    }

    /**
     * Execute a parameterized SELECT query using native MySQLi prepared statements.
     *
     * @param  string  $sql
     * @param  string  $types  e.g. 'si' for string, int
     * @param  array<int, mixed>  $params
     * @return array<int, array<string, mixed>>
     */
    public function select(string $sql, string $types = '', array $params = []): array
    {
        $conn = $this->connect();
        $stmt = mysqli_prepare($conn, $sql);

        if (! $stmt) {
            throw new RuntimeException('MySQLi prepare failed: ' . mysqli_error($conn));
        }

        if ($types !== '' && count($params) > 0) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        if (! mysqli_stmt_execute($stmt)) {
            $err = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new RuntimeException('MySQLi execute failed: ' . $err);
        }

        $result = mysqli_stmt_get_result($stmt);
        $rows = [];

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }

        mysqli_stmt_close($stmt);

        return $rows;
    }

    /**
     * Execute a parameterized INSERT / UPDATE / DELETE statement.
     */
    public function execute(string $sql, string $types = '', array $params = []): int
    {
        $conn = $this->connect();
        $stmt = mysqli_prepare($conn, $sql);

        if (! $stmt) {
            throw new RuntimeException('MySQLi prepare failed: ' . mysqli_error($conn));
        }

        if ($types !== '' && count($params) > 0) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }

        if (! mysqli_stmt_execute($stmt)) {
            $err = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new RuntimeException('MySQLi execute failed: ' . $err);
        }

        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        return (int) $affected;
    }

    /**
     * Gather comprehensive database health diagnostics via native MySQLi.
     *
     * @return array<string, mixed>
     */
    public function getHealthDiagnostics(): array
    {
        $started = microtime(true);

        try {
            $conn = $this->connect();
            $latencyMs = round((microtime(true) - $started) * 1000, 2);

            $serverInfo = mysqli_get_server_info($conn);
            $hostInfo = mysqli_get_host_info($conn);
            $charset = mysqli_character_set_name($conn);
            $dbName = (string) config('mysqli.database', 'ipess_jostum_db');

            $dbMeta = $this->select(
                'SELECT DEFAULT_CHARACTER_SET_NAME AS charset_name, DEFAULT_COLLATION_NAME AS collation_name FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?',
                's',
                [$dbName]
            );

            $tables = $this->select(
                'SELECT TABLE_NAME AS table_name, ENGINE AS engine, TABLE_ROWS AS approx_rows, ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 2) AS size_kb, TABLE_COLLATION AS table_collation FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? ORDER BY TABLE_NAME ASC',
                's',
                [$dbName]
            );

            $totalSizeKb = 0.0;
            foreach ($tables as &$tbl) {
                $totalSizeKb += (float) ($tbl['size_kb'] ?? 0);
                // Fetch exact row count safely for known schema tables
                $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $tbl['table_name']);
                $countResult = @mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM `{$safeTable}`");
                if ($countResult) {
                    $cRow = mysqli_fetch_assoc($countResult);
                    $tbl['exact_rows'] = (int) ($cRow['cnt'] ?? 0);
                    mysqli_free_result($countResult);
                } else {
                    $tbl['exact_rows'] = (int) ($tbl['approx_rows'] ?? 0);
                }
            }
            unset($tbl);

            return [
                'connected' => true,
                'latency_ms' => $latencyMs,
                'server_version' => $serverInfo,
                'host_info' => $hostInfo,
                'database' => $dbName,
                'connection_charset' => $charset,
                'schema_charset' => $dbMeta[0]['charset_name'] ?? 'unknown',
                'schema_collation' => $dbMeta[0]['collation_name'] ?? 'unknown',
                'table_count' => count($tables),
                'total_size_kb' => round($totalSizeKb, 2),
                'tables' => $tables,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'connected' => false,
                'latency_ms' => round((microtime(true) - $started) * 1000, 2),
                'server_version' => null,
                'host_info' => null,
                'database' => (string) config('mysqli.database', 'ipess_jostum_db'),
                'connection_charset' => null,
                'schema_charset' => null,
                'schema_collation' => null,
                'table_count' => 0,
                'total_size_kb' => 0,
                'tables' => [],
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate a clean SQL backup dump (DDL + INSERT statements) using native MySQLi.
     */
    public function generateSqlBackup(): string
    {
        $conn = $this->connect();
        $dbName = (string) config('mysqli.database', 'ipess_jostum_db');

        $lines = [
            '-- IPESS-JOSTUM Institutional Platform SQL Backup',
            '-- Generated via MysqliConnectionService on ' . now()->toDateTimeString(),
            '-- Database: ' . $dbName,
            'SET NAMES utf8mb4;',
            'SET FOREIGN_KEY_CHECKS = 0;',
            '',
        ];

        $tables = $this->select(
            'SELECT TABLE_NAME AS table_name FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = "BASE TABLE" ORDER BY TABLE_NAME ASC',
            's',
            [$dbName]
        );

        foreach ($tables as $tbl) {
            $tableName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $tbl['table_name']);
            if ($tableName === '') {
                continue;
            }

            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "-- Table structure for `{$tableName}`";
            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "DROP TABLE IF EXISTS `{$tableName}`;";

            $createRes = mysqli_query($conn, "SHOW CREATE TABLE `{$tableName}`");
            if ($createRes) {
                $createRow = mysqli_fetch_row($createRes);
                if (isset($createRow[1])) {
                    $lines[] = $createRow[1] . ';';
                }
                mysqli_free_result($createRes);
            }

            $dataRes = mysqli_query($conn, "SELECT * FROM `{$tableName}`");
            if ($dataRes && mysqli_num_rows($dataRes) > 0) {
                while ($row = mysqli_fetch_assoc($dataRes)) {
                    $cols = array_map(fn ($col) => "`{$col}`", array_keys($row));
                    $vals = array_map(function ($val) use ($conn) {
                        if ($val === null) {
                            return 'NULL';
                        }

                        return "'" . mysqli_real_escape_string($conn, (string) $val) . "'";
                    }, array_values($row));

                    $lines[] = "INSERT INTO `{$tableName}` (" . implode(', ', $cols) . ') VALUES (' . implode(', ', $vals) . ');';
                }
                mysqli_free_result($dataRes);
            }

            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';

        return implode("\n", $lines);
    }

    /**
     * Export any allowed institutional table to CSV rows via native MySQLi.
     *
     * @return array{headers: array<int, string>, rows: array<int, array<int, mixed>>}
     */
    public function exportTableData(string $tableName): array
    {
        $allowed = [
            'users',
            'units',
            'academic_tracks',
            'courses',
            'applications',
            'invoices_payments',
            'enrollments',
            'safeguard_tickets',
            'posts_bulletins',
            'impact_metrics',
            'faqs',
            'audit_logs',
        ];

        if (! in_array($tableName, $allowed, true)) {
            throw new RuntimeException('Export not permitted for table: ' . $tableName);
        }

        $rows = $this->select("SELECT * FROM `{$tableName}` ORDER BY id ASC");
        if (empty($rows)) {
            return ['headers' => [], 'rows' => []];
        }

        $headers = array_keys($rows[0]);
        $data = array_map(fn ($r) => array_values($r), $rows);

        return [
            'headers' => $headers,
            'rows' => $data,
        ];
    }
}
