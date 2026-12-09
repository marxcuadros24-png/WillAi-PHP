<?php

namespace App\Console\Commands;

use App\Services\NasaFirmsService;
use Illuminate\Console\Command;

class SyncFirmsCommand extends Command
{
    protected $signature = 'firms:sync {--dias=2 : Cantidad de días a consultar}';

    protected $description = 'Sincroniza detecciones satelitales NASA FIRMS para Parinacochas';

    public function handle(NasaFirmsService $firmsService): int
    {
        $resultado = $firmsService->sincronizar((int) $this->option('dias'));

        if ($resultado['ok']) {
            $this->info($resultado['mensaje']);

            return self::SUCCESS;
        }

        $this->error($resultado['mensaje']);

        return self::FAILURE;
    }
}
