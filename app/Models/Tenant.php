<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'tenant_type',
        'api_key',
        'db_host',
        'db_name',
        'db_user',
        'db_pass'
    ];

    public function companies()
    {
        return $this->hasMany(Company::class);
    }


    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
