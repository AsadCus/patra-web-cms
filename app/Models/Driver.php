<?php

namespace App\Models;

use App\Models\User;
use App\Models\DriverLog;
use App\Models\FileUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Driver extends Model
{
    use HasFactory;

    protected $table = 'drivers';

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

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemohon(){
        return $this->hasOne(Pemohon::class);
    }

    public function fileUpload(){
        return $this->belongsTo(FileUpload::class, 'file_upload_id');
    }

    public function driverLogs(){
        return $this->hasMany(DriverLog::class);
    }
}
