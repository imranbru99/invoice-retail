<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailRecord extends Model
{
    protected $table = 'b0060_record';

    protected $fillable = ['invoice_no', 'bill_to', 'issued_on', 'tax_amount', 'shelf_price', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'shelf_price' => 'decimal:2', 'approved_flag' => 'boolean'];
}
