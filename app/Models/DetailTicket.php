<?php

namespace App\Models;

use App\Models\Ticket;
use App\Models\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailTicket extends Model
{
    use HasFactory;

    protected $table = 'detail_tickets';

    protected $primaryKey = 'id';

    protected $guarded = [];

    public function ticket(){
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function fileUpload(){
        return $this->belongsTo(FileUpload::class, 'file_upload_id');
    }

    public function source(){
        return $this->belongsTo(Source::class, 'source_id');
    }
}
