<?php

namespace App\Console\Commands;

use App\Http\Controllers\MediaController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigratePrivateMedia extends Command
{
    protected $signature = 'media:migrate-private {--dry-run : Tampilkan file yang akan dipindahkan tanpa mengubah disk}';

    protected $description = 'Pindahkan foto absensi, lembur, on-call, dan profil dari disk public ke disk privat (local)';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $publicDisk = Storage::disk('public');
        $localDisk = Storage::disk('local');

        $moved = 0;
        $skipped = 0;
        $failed = 0;

        foreach (MediaController::ALLOWED_PREFIXES as $prefix) {
            $folder = rtrim($prefix, '/');
            if (!$publicDisk->exists($folder)) {
                continue;
            }

            $files = $publicDisk->allFiles($folder);
            foreach ($files as $file) {
                if ($dryRun) {
                    $this->line("[DRY-RUN] Akan memindahkan: {$file}");
                    $moved++;
                    continue;
                }

                try {
                    if (!$localDisk->exists($file)) {
                        $contents = $publicDisk->get($file);
                        if (!$localDisk->put($file, $contents)) {
                            $this->error("Gagal menulis ke disk local: {$file}");
                            $failed++;
                            continue;
                        }
                    } else {
                        $skipped++;
                    }

                    if ($localDisk->exists($file) && $localDisk->size($file) === $publicDisk->size($file)) {
                        $publicDisk->delete($file);
                        $moved++;
                    } else {
                        $this->error("Verifikasi ukuran gagal untuk: {$file}");
                        $failed++;
                    }
                } catch (\Throwable $e) {
                    $this->error("Error memindahkan {$file}: " . $e->getMessage());
                    $failed++;
                }
            }
        }

        $this->info("Selesai. Dipindahkan: {$moved}, Sudah ada di local: {$skipped}, Gagal: {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
