<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\UserEvent;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function overview()
    {
        $funnel = UserEvent::select('event', DB::raw('COUNT(*) c'))->groupBy('event')->get();
        return response()->json($funnel);
    }
}