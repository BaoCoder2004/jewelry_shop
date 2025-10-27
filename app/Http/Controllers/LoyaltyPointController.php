<?php
namespace App\Http\Controllers;

use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;

class LoyaltyPointController extends Controller
{
    public function index()
    {
        $points = LoyaltyPoint::with('user')->latest()->paginate(20);
        return view('loyalty_points.index', compact('points'));
    }

    public function show(LoyaltyPoint $loyaltyPoint)
    {
        return view('loyalty_points.show', compact('loyaltyPoint'));
    }

    public function destroy(LoyaltyPoint $loyaltyPoint)
    {
        $loyaltyPoint->delete();
        return back()->with('ok', 'Record deleted');
    }
}
