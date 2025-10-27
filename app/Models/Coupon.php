<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Coupon extends Model {
  protected $fillable=['title', 'code','type','value','min_order','max_uses','used','starts_at','ends_at','active'];
  protected $casts=['starts_at'=>'datetime','ends_at'=>'datetime','active'=>'boolean'];
  public function users(){ return $this->belongsToMany(User::class); }
}
