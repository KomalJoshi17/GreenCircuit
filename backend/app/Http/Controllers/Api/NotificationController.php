<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function list(Request $request)
    {
        $user = auth()->user();
        $notes = Notification::where('user_id',$user->id)->orderBy('created_at','desc')->paginate(20);
        return response()->json(['success'=>true,'data'=>$notes]);
    }

    public function markRead($id)
    {
        $note = Notification::find($id);
        if (!$note) return response()->json(['success'=>false,'error'=>'Notification not found'],404);
        $note->read_at = now();
        $note->save();
        return response()->json(['success'=>true,'data'=>$note]);
    }
}
