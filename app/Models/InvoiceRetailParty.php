<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailParty extends Model
{
    protected $table = 'b0060_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'open_balance', 'window_end'];

    protected $casts = ['last_visit_on' => 'date', 'open_balance' => 'decimal:2', 'window_end' => 'datetime'];
}
