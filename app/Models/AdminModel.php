<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminModel extends Authenticatable
{
    use HasFactory;

    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'login_Id';

    protected $fillable = [
        'admin_Id',
        'employeeId',
        'name',
        'contact',
        'email',
        'images',
        'joing_date',
        'role'
    ];

    protected $hidden = [
        'Password',
        'TranPassword',
    ];
}
