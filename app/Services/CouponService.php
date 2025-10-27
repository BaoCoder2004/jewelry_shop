<?php
namespace App\Services;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CouponService {
  public function apply(string $code, int $subtotal): array {
    $c = Coupon::where('code',$code)->where('active',true)
      ->where(function($q){ $q->whereNull('starts_at')->orWhere('starts_at','<=',now()); })
      ->where(function($q){ $q->whereNull('ends_at')->orWhere('ends_at','>=',now()); })
      ->firstOrFail();

    abort_if($c->max_uses && $c->used >= $c->max_uses, 400, 'Mã đã hết lượt');
    abort_if($subtotal < $c->min_order, 400, 'Chưa đạt giá trị tối thiểu');
    abort_if($c->users()->where('user_id',Auth::id())->exists(), 400, 'Bạn đã dùng mã này');

    $discount = $c->type === 'percent' ? intdiv($subtotal*$c->value,100) : min($c->value,$subtotal);
    return ['coupon'=>$c,'discount'=>$discount];
  }
}
