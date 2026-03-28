<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use Illuminate\Support\Facades\Config;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Exemplu pentru Tenant One
        Config::set('database.connections.tenant_mysql', [
            'driver' => 'mysql',
            'host' => env('TENANT_DB_HOST', '127.0.0.1'),
            'port' => env('TENANT_DB_PORT', '3306'),
            'database' => env('TENANT_DB_DATABASE', 'tenant1_db'),
            'username' => env('TENANT_DB_USERNAME', 'root'),
            'password' => env('TENANT_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ]);

        Company::create([
            'company_name' => 'Company A',
        ]);

        Company::create([
            'company_name' => 'Company B',
        ]);


        Company::create([
            'company_name' => 'Company C',
        ]);
    }
}
