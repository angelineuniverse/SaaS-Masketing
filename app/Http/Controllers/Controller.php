<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;

abstract class Controller
{
    public function formValidation($request, $items){
        $validate = Validator::make($request, $items);
        if ($validate->fails()) return abort(400, $validate->errors()->all()); 
        else return null;
    }
    
    public function resMessage($data = null, $msg, $code = 1, $notify = null){
        return response()->json([
            'code' => $code,
            'message' => $msg,
            'data' => $data,
            'notify' => $notify
        ], $code ? 200 : 400);
    }
}
