<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'tenant_id',
        'company_id',
        'description',
        'qty',
        'units',
        'unit_price',
        'total'
    ];

    public function tenant()
   {
       return $this->belongsTo(Tenant::class);
   }

   public function company()
   {
       return $this->belongsTo(Company::class, 'company_id', 'id');
   }
}
