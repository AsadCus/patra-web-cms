<?php

namespace App\Models;

use App\Models\Priority;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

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

    public function division(){
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function priority(){
        return $this->belongsTo(Priority::class, 'priority_id');
    }

    public function parentCategory()
    {
        return $this->belongsTo(Category::class, 'ref_id');
    }

    public function icon()
    {
        return $this->belongsTo(Icon::class, 'icon_url');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'ref_id', 'id');
    }
}
