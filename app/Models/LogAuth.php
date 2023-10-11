<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAuth extends Model
{
    use HasFactory;

    protected $table = 'log_auths';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
