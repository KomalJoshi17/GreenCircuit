<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Slot;
use App\Models\Agency;
use App\Models\User;
use App\Models\Notification;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $user = auth()->user();
        $data = $request->only(['agency_id','slot_id','items','scheduled_date','scheduled_time','pickup_address','notes']);
        // Basic validation
        if (empty($data['agency_id']) || empty($data['items'])) {
            return response()->json(['success'=>false,'error'=>'Agency and items are required'],400);
        }
        $agency = Agency::find($data['agency_id']);
        if (!$agency) return response()->json(['success'=>false,'error'=>'Agency not found'],404);

        // Generate bookingId
        $count = Booking::count();
        $bookingId = sprintf('ECO-%06d', $count+1);

        $booking = Booking::create([
            'user_id'=>$user->id,
            'agency_id'=>$agency->id,
            'slot_id'=>$data['slot_id'] ?? null,
            'booking_id'=>$bookingId,
            'items'=>json_encode($data['items']),
            'scheduled_date'=>$data['scheduled_date'] ?? now(),
            'scheduled_time'=>$data['scheduled_time'] ?? 'TBD',
            'pickup_address'=>json_encode($data['pickup_address'] ?? []),
            'notes'=>$data['notes'] ?? '',
            'status'=>'pending',
            'eco_points_earned'=>0
        ]);

        Notification::create([ 'user_id'=>$user->id, 'type'=>'booking', 'title'=>'Booking Confirmed', 'message'=>"Your booking {$bookingId} has been placed." ]);

        return response()->json(['success'=>true,'data'=>$booking],201);
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $bookings = Booking::where('user_id',$user->id)->orderBy('created_at','desc')->paginate(10);
        return response()->json(['success'=>true,'data'=>$bookings]);
    }

    public function show($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success'=>false,'error'=>'Booking not found'],404);
        return response()->json(['success'=>true,'data'=>$booking]);
    }

    public function updateStatus(Request $request,$id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success'=>false,'error'=>'Booking not found'],404);
        $status = $request->input('status');
        $booking->status = $status;
        // If completed, award eco points (simple formula)
        if ($status === 'completed' && $booking->eco_points_earned == 0) {
            $items = json_decode($booking->items, true) ?: [];
            $totalWeight = array_sum(array_map(fn($i)=>($i['estimatedWeight'] ?? ($i['weight'] ?? ($i['quantity']*2))), $items));
            $points = max(1,intval(round($totalWeight * 0.25)));
            $booking->eco_points_earned = $points;
            $booking->completed_at = now();
            $user = User::find($booking->user_id);
            if ($user) {
                $user->increment('eco_points',$points);
                $user->increment('total_pickups',1);
            }
        }
        $booking->save();
        return response()->json(['success'=>true,'data'=>$booking]);
    }
}
