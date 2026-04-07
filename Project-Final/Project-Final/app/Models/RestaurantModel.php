<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantModel extends Model
{
    protected $table = 'tbl_restaurants';
    protected $primaryKey = 'id'; 
    protected $fillable = ['restaurant_name', 'restaurant_detail', 'restaurant_price', 'restaurant_img', 'detailCreate' , 'category' , 'phone' , 'map_location'];
    public $incrementing = true; 
    public $timestamps = false;  
}
