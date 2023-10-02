<?php

namespace App\Models;

use App\Models\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function fileUpload(){
        return $this->belongsTo(FileUpload::class, 'file_upload_id');
    }
}
