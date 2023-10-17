<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DraftTicket extends Model
{
    use HasFactory;

    protected $table = 'draft_tickets';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
