<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class QqcodeuserController extends Controller
{
    
    public function index(Request $request)
    {   
       

			print_r($request);
                      
                       return response()->json(['status'=>1,'message'=>'success','question_key'=>$question_key, 'phoneno'=>$phoneno, 'option_weight'=>$option_weight,'org_key'=>$org_key,'option_response'=>$option_value]);
                      
                   
                }
        

    }

    
    

