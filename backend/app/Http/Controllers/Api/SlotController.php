<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slot;

class SlotController extends Controller
{
    public function index(Request $request)
    {
        $slots = Slot::orderBy('start_time')->get();
        return response()->json(['success'=>true,'data'=>$slots]);
    }

    public function create(Request $request)
    {
        $slot = Slot::create($request->only(['start_time','end_time','status','capacity']));
        return response()->json(['success'=>true,'data'=>$slot],201);
    }

    public function update(Request $request,$id)
    {
        $slot = Slot::find($id);
        if (!$slot) return response()->json(['success'=>false,'error'=>'Slot not found'],404);
        $slot->fill($request->only(['start_time','end_time','status','capacity']));
        $slot->save();
        return response()->json(['success'=>true,'data'=>$slot]);
    }
}
