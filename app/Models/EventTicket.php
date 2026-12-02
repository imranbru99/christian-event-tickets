<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventTicket extends Model
{
    protected $table = 'event_tickets';

    protected $fillable = ['event_name', 'holder_name', 'event_on', 'price', 'scanned', 'seat_code', 'door_note'];

    protected $casts = ['event_on' => 'date', 'price' => 'decimal:2', 'scanned' => 'boolean'];
}
