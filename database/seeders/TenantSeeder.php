<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::create([
            'name' => 'Tenant One',
            'tenant_type' => 'dedicated',
            'api_key' => 'tenant1apikey',
            'db_host' => 'localhost',
            'db_name' => 'tenant1_db',
            'db_user' => 'root',
            'db_pass' => 'password',
        ]);

        Tenant::create([
            'name' => 'Tenant Two',
            'tenant_type' => 'dedicated',
            'api_key' => 'tenant2apikey',
            'db_host' => 'localhost',
            'db_name' => 'tenant2_db',
            'db_user' => 'root',
            'db_pass' => 'password',
        ]);
    }
}
