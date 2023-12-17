<?php

namespace App\Models;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Activity;
use App\Models\Division;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketHistory extends Model
{
    use HasFactory;

    protected $table = 'ticket_histories';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function ticket(){
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function activity(){
        return $this->belongsTo(Activity::class, 'activity_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function division(){
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function readBy(){
        return $this->belongsTo(User::class, 'read_by');
    }

    public function dibuatOleh(){
        return $this->belongsTo(User::class, 'added_by');
    }

    public function addedBy(){
        return $this->belongsTo(User::class, 'added_by');
    }

    public function actionHistories(){
        return $this->hasMany(ActionHistory::class);
    }
}
