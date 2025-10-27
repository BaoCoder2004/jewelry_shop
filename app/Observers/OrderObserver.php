<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\LoyaltyPoint;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPaidMail;

class OrderObserver
{
    public function updated(Order $o)
    {
        if ($o->wasChanged('status') && in_array($o->status, ['paid', 'completed', 'delivered', 1, '1', 'success'])) {
            $col = collect(['grand_total', 'total', 'total_amount', 'amount', 'total_price'])
                ->first(fn($c) => \Schema::hasColumn('orders', $c)) ?? 'total';

            $amount = (int) $o->{$col};
            $points = intdiv($amount, 10000); // 10k VND = 1 điểm

            LoyaltyPoint::create([
                'user_id' => $o->user_id,
                'delta' => $points,
                'reason' => "Điểm từ đơn #{$o->id}"
            ]);

            if ($o->user && $o->user->email) {
                Mail::to($o->user->email)->queue(new OrderPaidMail($o));
            }
        }
    }
}
