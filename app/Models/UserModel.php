<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class UserModel extends Model
{
    use HasFactory;

    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'login_Id';

    protected $fillable = [
        'login_Id', 'name', 'email', 'contact', 'email_verified_at', 
        'remember_token', 'created_at', 'updated_at', 'images', 'joing_date', 'designation', 'role'
    ];

    protected $hidden = [
        'Password',
        'TranPassword',
    ];
}
