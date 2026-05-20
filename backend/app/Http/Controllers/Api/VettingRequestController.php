<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VettingRequest;

class VettingRequestController extends Controller
{
    public function index(Request $request)
    {
        $q = VettingRequest::query();
        if ($status = $request->query('status')) $q->where('status',$status);
        $results = $q->orderBy('submitted_at','desc')->paginate(20);
        return response()->json(['success'=>true,'data'=>$results]);
    }

    public function show($id)
    {
        $r = VettingRequest::find($id);
        if (!$r) return response()->json(['success'=>false,'error'=>'Request not found'],404);
        return response()->json(['success'=>true,'data'=>$r]);
    }
}
