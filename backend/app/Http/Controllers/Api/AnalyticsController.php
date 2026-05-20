<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Agency;

class AnalyticsController extends Controller
{
    public function dashboard()
    {
        $totalBookings = Booking::count();
        $completed = Booking::where('status','completed')->count();
        $waste = Booking::where('status','completed')->sum('eco_points_earned');
        $topAgencies = Agency::orderBy('total_bookings','desc')->limit(5)->get();
        return response()->json(['success'=>true,'data'=>compact('totalBookings','completed','waste','topAgencies')]);
    }
}
