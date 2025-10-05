<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Spatie\DbDumper\Compressors\GzipCompressor;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the whole database';

    /**
     * Indicates whether the command should be shown in the Artisan command list.
     *
     * @var bool
     */
    protected $hidden = true;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $connection_name = \Config::get('database.default');
        $connection = \Config::get(sprintf('database.connections.%s', $connection_name));

        $path = storage_path('app/backups');

        \File::ensureDirectoryExists($path);

        $date = Carbon::now();
        $date_format = 'Y-m-d_H-i';

        \Spatie\DbDumper\Databases\MySql::create()
            ->setDbName($connection['database'])
            ->setHost($connection['host'])
            ->setUserName($connection['username'])
            ->setPassword($connection['password'])
            ->useCompressor(new GzipCompressor)
            ->dumpToFile(sprintf('%s/%s.sql.gz', $path, $date->format($date_format)));

        \File::delete(sprintf('%s/%s.sql.gz', $path, $date->subMonths(2)->format($date_format)));
    }
}
