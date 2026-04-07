<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteModel extends Model
{
    protected $table = 'tbl_favorite';
    protected $primaryKey = 'favorite_id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false; 

    protected $fillable = ['member_id', 'restaurant_id'];

    public function member()
    {
        return $this->belongsTo(MemberModel::class, 'member_id', 'member_id');
    }

    public function restaurant()
    {
        
        return $this->belongsTo(RestaurantModel::class, 'restaurant_id', 'id');
    }
}
