<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    use HasFactory;

    protected $table = 'sources';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function detailTickets()
    {
        return $this->hasMany(DetailTicket::class);
    }

    public function icon()
    {
        return $this->belongsTo(Icon::class, 'icon_url');
    }
}
