<?php

namespace App\Models;

use App\Models\Chat;
use App\Models\Role;
use App\Models\Driver;
use App\Models\Division;
use App\Models\FileUpload;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function logAuths()
    {
        return $this->hasMany(logAuth::class);
    }

    public function division(){
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function role(){
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hasPermission($permission){
        return $this->role->permissions->contains('name', $permission);
    }

    public function fileUpload(){
        return $this->belongsTo(FileUpload::class, 'file_upload_id');
    }

    public function tickets(){
        return $this->hasMany(Ticket::class);
    }

    public function driver(){
        return $this->hasOne(Driver::class, 'user_id');
    }

    public function chats(){
        return $this->hasMany(Chat::class);
    }

    public function contacts(){
        return $this->hasMany(Contact::class);
    }

    public function customerMessages(){
        return $this->hasMany(CustomerMessage::class);
    }
}
