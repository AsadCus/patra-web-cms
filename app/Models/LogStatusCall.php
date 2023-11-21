<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogStatusCall extends Model
{
    use HasFactory;

    protected $table = 'log_status_calls';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
