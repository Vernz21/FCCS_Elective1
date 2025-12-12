<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    // ACCESSOR PARA SA ROLE
    public function getRoleAttribute()
    {
        return $this->role_id == 1 ? 'Admin' : 'Student';
    }

    public function adminDetail()
    {
        return $this->hasOne(AdminDetail::class);
    }

    public function studentDetail()
    {
        return $this->hasOne(StudentDetail::class);
    }
}

