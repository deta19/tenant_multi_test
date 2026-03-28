<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class MigrateTenantEnv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-tenant-env';

    /**
     * The console command description.
     *
     * @var string
     */
     protected $description = 'Run tenant migrations using .env tenant DB variables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Running tenant migrations using .env variables...");

        Artisan::call('migrate', [
            '--database' => 'tenant_mysql',
            '--path' => 'database/migrations/tenants',
            '--force' => true,
        ]);

        $this->info("Tenant migrations completed.");
    }
}
