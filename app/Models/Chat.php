<?php

namespace App\Models;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Pemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chat extends Model
{
    use HasFactory;

    protected $table = 'chats';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function ticket(){
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function pemohon(){
        return $this->belongsTo(Pemohon::class, 'pemohon_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
