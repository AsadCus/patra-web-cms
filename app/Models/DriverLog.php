<?php

namespace App\Models;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverLog extends Model
{
    use HasFactory;

    protected $table = 'driver_logs';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function driver(){
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
