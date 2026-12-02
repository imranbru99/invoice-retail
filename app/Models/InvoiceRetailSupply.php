<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailSupply extends Model
{
    protected $table = 'b0060_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'preferred', 'quality_ok', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
