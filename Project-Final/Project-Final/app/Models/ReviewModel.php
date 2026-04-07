<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewModel extends Model
{
    protected $table = 'tbl_review';
    protected $primaryKey = 'review_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false; 

    
    protected $fillable = [
        'id',             
        'member_id',
        'review_rating',
        'review_comment',
        'dateCreate',
    ];

    protected $casts = [
        'id'            => 'int',
        'member_id'     => 'int',
        'review_rating' => 'int',
        'dateCreate'    => 'datetime', // 'datetime:Y-m-d H:i:s'
    ];

    /* ---------- Relations ---------- */
    public function member()
    {
        return $this->belongsTo(MemberModel::class, 'member_id', 'member_id');
    }

    public function restaurant()
    {
        return $this->belongsTo(RestaurantModel::class, 'id', 'id');
    }

    /* ---------- Scopes ---------- */
    public function scopeForRestaurant($q, int $rid)
    {
        return $q->where('id', $rid);
    }

    public function scopeForMember($q, int $memberId)
    {
        return $q->where('member_id', $memberId);
    }

    public function scopeWithRelations($q)
    {
        return $q->with(['member', 'restaurant']);
    }

    /* ---------- Convenience alias (ไม่เปลี่ยนสคีมา) ---------- */
    public function getRestaurantIdAttribute()
    {
        return $this->attributes['id'] ?? null;
    }

    public function setRestaurantIdAttribute($value): void
    {
        $this->attributes['id'] = (int) $value;
    }
}
