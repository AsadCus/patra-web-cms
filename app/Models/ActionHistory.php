<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionHistory extends Model
{
    use HasFactory;

    protected $table = 'action_histories';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function ticket(){
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function ticketHistory(){
        return $this->belongsTo(TicketHistory::class, 'ticket_history_id');
    }
}
