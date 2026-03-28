<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\Tenant;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $tenant1 = Tenant::where('name', 'Tenant One')->first();
        $tenant2 = Tenant::where('name', 'Tenant Two')->first();

        Invoice::create([
            'tenant_id' => $tenant1->id,
            'company_id' => 1,
            'description' => 'Website Development',
            'qty' => 10,
            'units' => 'hours',
            'unit_price' => 50,
            'total' => 500,
        ]);

        Invoice::create([
            'tenant_id' => $tenant2->id,
            'company_id' => null,
            'description' => 'SEO Services',
            'qty' => 5,
            'units' => 'hours',
            'unit_price' => 100,
            'total' => 500,
        ]);
    }
}
