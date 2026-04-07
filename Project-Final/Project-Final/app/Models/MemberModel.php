<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberModel extends Model
{
    protected $table = 'tbl_member';
    protected $primaryKey = 'member_id';
    protected $fillable = [
        'member_name',
        'member_username',
        'dateCreate',
    ];
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';
}

