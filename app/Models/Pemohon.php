<?php

namespace App\Models;

use App\Models\Chat;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemohon extends Model
{
    use HasFactory;

    protected $table = 'pemohons';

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

    public function driver(){
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function chats(){
        return $this->hasMany(Chat::class);
    }

    public function contacts(){
        return $this->hasMany(Contact::class);
    }

    public function historyCalls(){
        return $this->hasMany(HistoryCall::class);
    }
}
