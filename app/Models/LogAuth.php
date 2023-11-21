<?php

namespace App\Models;
use App\Models\User;
use App\Models\Label;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogAuth extends Model
{
    use HasFactory;

    protected $table = 'log_auths';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function label(){
        return $this->belongsTo(Label::class, 'label_id');
    }
}
