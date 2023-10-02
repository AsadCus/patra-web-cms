<?php

namespace App\Models;

use App\Models\Chat;
use App\Models\Pemohon;
use App\Models\Category;
use App\Models\DetailTicket;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $primaryKey = 'id';

    protected $guarded = [];

    protected static function booted(){
        static::creating(function($model){
            $model->created_by = Auth::id();
            $model->updated_by = Auth::id();
        });

        static::saving(function($model){
            $model->updated_by = Auth::id();
        });
    }

    public function priority(){
        return $this->belongsTo(Priority::class, 'priority_id');
    }
    
    public function pemohon(){
        return $this->belongsTo(Pemohon::class, 'pemohon_id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function detailTicket(){
        return $this->hasOne(DetailTicket::class, 'ticket_id');
    }

    public function ticketHistories(){
        return $this->hasMany(TicketHistory::class);
    }

    public function chats(){
        return $this->hasMany(Chat::class);
    }
}
