<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerMessageHistory extends Model
{
    use HasFactory;

    protected $table = 'customer_message_histories';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
