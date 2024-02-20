<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketCode extends Model
{
    use HasFactory;

    protected $table = 'ticket_codes';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
