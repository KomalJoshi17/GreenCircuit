<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $reds = Redemption::where('user_id',$user->id)->orderBy('created_at','desc')->get();
        return response()->json(['success'=>true,'data'=>$reds]);
    }
}
