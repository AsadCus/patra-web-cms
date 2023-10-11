<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Priority extends Model
{
    use HasFactory;

    protected $table = 'priorities';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function categories(){
        return $this->hasMany(Category::class);
    }
}
