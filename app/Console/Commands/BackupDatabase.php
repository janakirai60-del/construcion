<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    protected $signature = 'mandala:backup {--keep=14 : Days of backups to keep}';

    protected $description = 'Back up the database (and write a manifest) into storage/app/backups, pruning old backups';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $stamp = now()->format('Ymd-His');
        $dir = 'backups/'.$stamp;
        $connection = config('database.default');

        try {
            if ($connection === 'sqlite') {
                $source = config('database.connections.sqlite.database');

                if ($source === ':memory:' || ! file_exists($source)) {
                    $this->error('SQLite database file not found: '.$source);

                    return self::FAILURE;
                }

                $disk->put($dir.'/database.sqlite', file_get_contents($source));
                $file = $dir.'/database.sqlite';
            } elseif ($connection === 'mysql') {
                $file = $dir.'/database.sql';
                $this->dumpMysql($disk->path($file));
            } else {
                $this->error('Backups are supported for sqlite and mysql connections; current: '.$connection);

                return self::FAILURE;
            }

            $counts = [];
            foreach (['services', 'projects', 'blog_posts', 'contact_messages', 'quote_requests', 'users'] as $table) {
                $counts[$table] = Schema::hasTable($table) ? DB::table($table)->count() : null;
            }

            $manifest = [
                'created_at' => now()->toIso8601String(),
                'connection' => $connection,
                'file' => $file,
                'counts' => $counts,
            ];

            $disk->put($dir.'/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));
            $this->prune($disk, (int) $this->option('keep'));

            $this->info('Backup created: '.$dir.' ('.$counts['projects'].' projects, '.$counts['quote_requests'].' quote requests)');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Backup failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }

    private function dumpMysql(string $path): void
    {
        $config = config('database.connections.mysql');
        $password = $config['password'] ?? '';

        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s %s %s > %s 2>&1',
            escapeshellarg($config['host'] ?? '127.0.0.1'),
            escapeshellarg((string) ($config['port'] ?? 3306)),
            escapeshellarg($config['username'] ?? 'root'),
            $password !== '' ? '--password='.escapeshellarg($password) : '',
            escapeshellarg($config['database'] ?? ''),
            escapeshellarg($path)
        );

        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            throw new \RuntimeException('mysqldump failed (exit '.$exitCode.'). Is MySQL client tools installed and DB credentials valid?');
        }
    }

    private function prune($disk, int $keepDays): void
    {
        $cutoff = now()->subDays($keepDays)->timestamp;

        foreach ($disk->directories('backups') as $directory) {
            $name = basename($directory);
            $time = strtotime(substr($name, 0, 4).'-'.substr($name, 4, 2).'-'.substr($name, 6, 2));

            if ($time !== false && $time < $cutoff) {
                $disk->deleteDirectory($directory);
                $this->info('Pruned old backup: '.$directory);
            }
        }
    }
}
