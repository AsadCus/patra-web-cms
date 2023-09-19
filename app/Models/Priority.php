<?php

namespace App\Models;

use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Priority extends Model
{
    use HasFactory;

    protected $table = 'priorities';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
}
