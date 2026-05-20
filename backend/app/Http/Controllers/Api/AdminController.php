<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agency;
use App\Models\Booking;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::count();
        $agencies = Agency::where('is_verified',true)->count();
        $bookings = Booking::count();
        return response()->json(['success'=>true,'data'=>['users'=>$users,'agencies'=>$agencies,'bookings'=>$bookings]]);
    }

    public function listUsers(Request $request)
    {
        $q = User::query();
        if ($search = $request->query('search')) {
            $q->where('name','like','%'.$search.'%')->orWhere('email','like','%'.$search.'%');
        }
        $users = $q->paginate(20);
        return response()->json(['success'=>true,'data'=>$users]);
    }

    public function approveAgency($id)
    {
        $agency = Agency::find($id);
        if (!$agency) return response()->json(['success'=>false,'error'=>'Agency not found'],404);
        $agency->is_verified = true;
        $agency->verification_status = 'approved';
        $agency->save();
        return response()->json(['success'=>true,'data'=>$agency]);
    }
}
