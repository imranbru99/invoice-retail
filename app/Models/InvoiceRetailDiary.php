<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailDiary extends Model
{
    protected $table = 'b0060_diary';

    protected $fillable = ['entry_title', 'happened_at', 'severity', 'witness_name', 'public_flag', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
