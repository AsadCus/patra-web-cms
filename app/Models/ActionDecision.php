<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionDecision extends Model
{
    use HasFactory;

    protected $table = 'action_decisions';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
