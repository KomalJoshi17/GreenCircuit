<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\BusinessCertificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function show($id)
    {
        $cert = Certificate::find($id) ?? BusinessCertificate::find($id);
        if (!$cert) return response()->json(['success'=>false,'error'=>'Certificate not found'],404);
        return response()->json(['success'=>true,'data'=>$cert]);
    }
}
