<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\User;
use App\Models\Notification;

class BusinessController extends Controller
{
    public function show($id)
    {
        $business = Business::find($id);
        if (!$business) return response()->json(['success'=>false,'error'=>'Business not found'],404);
        return response()->json(['success'=>true,'data'=>$business]);
    }

    public function update(Request $request,$id)
    {
        $business = Business::find($id);
        if (!$business) return response()->json(['success'=>false,'error'=>'Business not found'],404);
        $business->fill($request->only(['company_name','email','phone','industry','address']));
        $business->save();
        return response()->json(['success'=>true,'data'=>$business]);
    }

    public function certificates($id)
    {
        // Placeholder: list business certificates
        return response()->json(['success'=>true,'data'=>[]]);
    }
}
