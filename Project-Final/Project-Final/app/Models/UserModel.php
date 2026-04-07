<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserModel extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_user';
    protected $primaryKey = 'user_id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'user_username',
        'user_password',
        'user_phone',
        'dateCreate',
    ];
    protected $hidden = ['user_password'];

    public function getAuthPassword()
    {
        return $this->user_password;
    }
}
