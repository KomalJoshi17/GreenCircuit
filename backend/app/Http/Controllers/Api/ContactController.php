<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->only(['name','email','subject','message']);
        $contact = Contact::create($data);
        return response()->json(['success'=>true,'data'=>$contact],201);
    }
}
