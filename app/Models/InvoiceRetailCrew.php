<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRetailCrew extends Model
{
    protected $table = 'b0060_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'hours_week', 'station_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
