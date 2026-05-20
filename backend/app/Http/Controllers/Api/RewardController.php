<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::orderBy('created_at','desc')->get();
        return response()->json(['success'=>true,'data'=>$rewards]);
    }

    public function redeem(Request $request,$id)
    {
        $user = auth()->user();
        $reward = Reward::find($id);
        if (!$reward) return response()->json(['success'=>false,'error'=>'Reward not found'],404);
        if ($reward->stock <= 0) return response()->json(['success'=>false,'error'=>'Out of stock'],400);
        // Basic redemption flow would be implemented here; placeholder
        return response()->json(['success'=>true,'message'=>'Redemption queued']);
    }
}
