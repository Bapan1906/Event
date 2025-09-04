<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class delsurvey extends Controller
{
	function index(){
	  $leave_details=  DB::transaction(function ($dd) {

                        
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call Reset_Survey_Status(52,27,1,7)"));
                    
                    return $dd;  
                }); 
	}

}