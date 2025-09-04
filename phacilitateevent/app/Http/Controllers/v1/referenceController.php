<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use DB;

class referenceController extends Controller
{
    public function show(Request $request)
    {
            $phoneno = $request->input('phoneno');

       
            $reference = $request->input('reference1');
            $mobile = $request->input('reference_mobile1');

             if(strlen($phoneno)>10){
                   $phoneno=substr($phoneno,2,10);
                }
            

            try {
                DB::table('pre_candidates')->where('mobile_nbr', $phoneno)->update([
                    'referral_name' => $reference,
                    'referral_no' => $mobile
                    
                ]);
            } catch (QueryException $e) {
                $msg = $e->getMessage();
                return response()->json(['status' => 0, 'message' => $msg]);
            }
      
        return response()->json(['status' => 1, 'message' => 'success']);
    }

      public function addsuggestion(Request $request)
    {
            $phoneno = $request->input('phoneno');

       
            $candidate_suggestion = $request->input('candidate_suggestion');
           

             if(strlen($phoneno)>10){
                   $phoneno=substr($phoneno,2,10);
                }
            

            try {
                DB::table('pre_candidates')->where('mobile_nbr', $phoneno)->update([
                    'candidate_suggestion' => $candidate_suggestion
                   
                    
                ]);
            } catch (QueryException $e) {
                $msg = $e->getMessage();
                return response()->json(['status' => 0, 'message' => $msg]);
            }
      
        return response()->json(['status' => 1, 'message' => 'success']);
    }
}


?>
    
    

