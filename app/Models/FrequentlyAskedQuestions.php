<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrequentlyAskedQuestions extends Model
{
    use HasFactory;

    protected $table = 'frequently_asked_questions';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
