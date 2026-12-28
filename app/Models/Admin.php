<?php

// namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Table('admin')]
#[Fillable([
    'nama',
    'email',
    'password',
])]

class Admin extends Authenticatable
{
    use Notifiable;
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // password otomatis di-hash saat disimpan
        ];
    }
}
