<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class StoreDeviceController extends Controller
{
    
    public function show(Request $request)
    {   
        $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i',
            'deviceId'=>'required|regex:/[0-9A-Za-z :\.\/\-]/i'
              
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message]);

                }
        }else{

                $org_key=$request->get('org_key');
                $language=$request->get('languageCode');
                $deviceId=$request->get('deviceId');
                $userId=$request->get('userId');
               

                $activeUsers = DB::table('firebase_auth')->where('userId', $userId)->where('deviceId', $deviceId)->get(); // Fetch users with 'active' status

                if(count($activeUsers)==0){

                        $alreadypresentUsers = DB::table('firebase_auth')->where('userId', $userId)->get();

                        if(count($alreadypresentUsers)==0){

                            $data=DB::table('firebase_auth')->insert([
                                                            'languageCode' => $language,
                                                            'org_key' => $org_key,
                                                            'userId' => $userId,
                                                            'deviceId' => $deviceId,
                                                            
                                                        ]);
                        }else{

                            $data=DB::table('firebase_auth')->where('userId', $userId)
                                                    ->update([

                                                                'deviceId' => $deviceId,
                                                                'languageCode' => $language,
                                                                'org_key' => $org_key

                                                            ]);
                        }
                        if(!is_null($data)) {
                             return response()->json(['status'=>1,'message'=>'Insertion Successfull']);


                        }  
                }else{
                             return response()->json(['status'=>1,'message'=>'Already Inserted']);


                } 
               

                   

              
            
        }

    }
}
    
    

