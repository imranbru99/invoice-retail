<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailCash extends Model
{
    protected $table = 'b0060_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'tax_amount', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
