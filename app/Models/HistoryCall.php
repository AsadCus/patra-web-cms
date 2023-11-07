<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryCall extends Model
{
    use HasFactory;

    protected $table = 'history_calls';
  
    protected $primaryKey = 'id';

    protected $guarded = [];

    public function pemohon(){
        return $this->belongsTo(Pemohon::class, 'pemohon_id');
    }
}
