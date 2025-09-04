<?php
namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests;
//=========================
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEmail;


use Illuminate\Support\Facades\Storage;

use App\Mail\EmailSmart;
use DateTime;
use DateInterval;
use DatePeriod;
use DateTimeZone;
use DB;
use Helpers;


class LoginController extends Controller
{
    
public function logintest(Request $request)
    {
	 return response()->json(['status'=>0,'message'=>"Wrong Password",'userInfo'=>null]);
	}
    public function login(Request $request)
    {
             $datamerge=array();
             $relationtype=array();
             #Email validation 
             
                    $validator= Validator::make($request->all(), [                        
                        
                        'username' => 'required|email|max:255|regex:/(.+)@(.+)\.(.+)/i',  
                        'password' =>'required'

                    ]);
                    if ($validator->fails()) {
                        
                        $errors = $validator->errors();
                        foreach ($errors->all() as $message) {
                            return response()->json(['status'=>0,'message'=>$message,'userInfo'=>null]);

                        }
                    }
           
                                $username=$request->get('username');
                                $password=$request->get('password');

                                #fetch password for the particular user
                                $users = DB::table('users')->select('id','name','email','password','status')->where('email',$username)->first();

                                //print_r($users);
                               // exit();
                                if(!is_null($users)){
                                    if($users->status==1){
                                        #match the db fetched password with user given password
                                        if(Hash::check($password, $users->password)) 
                                        {
                                            $id=$users->id;

												$user_details = DB::table('users')->select('id','name','email','password','status','phone_number','role_id')->where('id',$id)->first();
												$role_id = $user_details->role_id;
                                                    //print_r($user_details);
                                            
                                                    #userdeatils are stored within a array                           
                                                    if(!is_null($user_details)){
                                                            //$path = 'public/storage/uploads/profile_img/';
															$user_role = DB::table('roles')->select('id','title')->where('id',$role_id)->first();
                                                           
                                                            if($user_role->id!=''){
                                                                                                             
                                                                $role=$user_role->title;
                                                            }else{
                                                                $role='Not Found';
                                                            }
                                                            $datamerge=array(
                                                                                
                                                                                "fullName"=> $user_details->name,
                                                                                "email"=> $user_details->email,
                                                                                "phoneNo"=> $user_details->phone_number,
                                                                                "store"=> $role,
                                                                                "storeId"=> $role_id,
                                                                                "user_id" => $user_details->id
                                                                            );
                                                            if(!is_null($user_details)) {
                                                                return response()->json(['status'=>1,'message'=>'Success','storeId'=> $role_id,'userInfo'=>$datamerge]);


                                                            }
                            
                                                    }else{

                                                        return response()->json(['status'=>0,'message'=>'No data found','userInfo'=>null]);

                                                    }
                                                                                     
                                        } else {
                                             $datamerge=array();
                                                return response()->json(['status'=>0,'message'=>"Wrong Password",'userInfo'=>null]);



                                        }
                                    }else{
                                         return response()->json(['status'=>0,'message'=>'Your account has been deleted, if you have any questions, please contact your administrator!','userInfo'=>null]);

                                    }
                                }else{
                                    return response()->json(['status'=>0,'message'=>'Please check the user details','userInfo'=>null]);

                                }
                                    

    
    }

    public function ResetPassword(Request $request){

                $datamerge=array();
                #validate userid,password,language
                $validator= Validator::make($request->all(), [
                            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                            'userId' => 'required|max:10|regex:/[0-9]/i',  
                            'password' =>'required'

                ]);
                if ($validator->fails()) {
                    
                    $errors = $validator->errors();
                    foreach ($errors->all() as $message) {
                        return response()->json(['status'=>0,'message'=>$message,'userInfo'=>null]);

                    }
                }
                $id=$request->get('userId');
                $password=Hash::make($request->get('password'));

                #reset password using sp
                $reset_password =  DB::transaction(function ($paramlist) use ($id,$password)
                {
                        $paramlist = DB::select(DB::raw('BEGIN'));
                        $paramlist = DB::select(DB::raw("CALL set_resert_user_password('".$id."','".$password."','user_profile_detail_cursor')"));
                        $paramlist = DB::select(DB::raw("FETCH ALL FROM user_profile_detail_cursor"));  
                        return $paramlist;  
                });

                
                if(!is_null($reset_password)){

                          #After changing password fetched user detils using sp
                         $user_details =  DB::transaction(function ($paramlist) use ($id)
                        {
                            $paramlist = DB::select(DB::raw('BEGIN'));
                            $paramlist = DB::select(DB::raw("CALL get_user_details('".$id."','org_user_detail_cursor')"));
                            $paramlist = DB::select(DB::raw("FETCH ALL FROM org_user_detail_cursor"));  
                            return $paramlist;  
                        });

                         #stored user details within a array
                        if(!is_null($user_details)){
                            $path = 'public/storage/uploads/profile_img/';
                            if($user_details[0]->is_password_created==1){
                                $passval=true;
                            }else{
                                $passval=false;
                            }
                            if($user_details[0]->relationship_typ_cd!=''){
                                $relationtype=explode("_",$user_details[0]->relationship_typ_cd);
                            
                                $role=$user_details[0]->org_user_typ_cd." ".$relationtype[1];
                            }else{
                                $role=$user_details[0]->org_user_typ_cd;
                            }
                            $datamerge=array(
                                                "userId"=>$user_details[0]->user_id,
                                                "fullName"=> $user_details[0]->user_name,
                                                "email"=> $user_details[0]->email,
                                                "phoneNo"=> $user_details[0]->mobile_nbr,
                                                "role"=> $role,
                                                "age"=> $user_details[0]->age,
                                                "profileImage"=> $user_details[0]->small_profile_picture_name,
                                                "gender"=> $user_details[0]->gender,
                                                "street_nbr"=> $user_details[0]->street_nbr,
                                                "street_name"=> $user_details[0]->street_name,
                                                "bldg_name"=> $user_details[0]->bldg_name,
                                                "city_name"=> $user_details[0]->city_name,
                                                "city_cd"=> $user_details[0]->city_cd,
                                                "zone_name"=> $user_details[0]->zone_name,
                                                "zone_cd"=> $user_details[0]->zone_cd,
                                                "district_name"=> $user_details[0]->district_name,
                                                "district_cd"=> $user_details[0]->district_cd,
                                                "state_name"=> $user_details[0]->state_name,
                                                "state_cd"=> $user_details[0]->state_cd,
                                                "country_name"=> $user_details[0]->country_name,
                                                "country_cd"=> $user_details[0]->country_cd,
                                                "profileImagePath"=> $path,
                                                "isPasswordCreated"=> $passval
                                                                                    
                                            );
                                    return response()->json(['status'=>1,'message'=>'Success','userInfo'=>$datamerge]);

                        }else{

                            return response()->json(['status'=>0,'message'=>'No data found','userInfo'=>null]);

                        }


                }else{

                    return response()->json(['status'=>0,'message'=>'No data found','userInfo'=>null]);

                }

    }

    public function ProfileInfo(Request $request){
                $datamerge=array();
                #validate userid and language
                $validator= Validator::make($request->all(), [
                            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                            'userId' => 'required|max:10|regex:/[0-9]/i'  
                ]);
                if ($validator->fails()) {
                    
                    $errors = $validator->errors();
                    foreach ($errors->all() as $message) {
                        return response()->json(['status'=>0,'message'=>$message,'userInfo'=>null]);

                    }
                }
                $id=$request->get('userId');
                #get user details from sp
                $user_details =  DB::transaction(function ($paramlist) use ($id)
                {
                    $paramlist = DB::select(DB::raw('BEGIN'));
                    $paramlist = DB::select(DB::raw("CALL get_user_details('".$id."','org_user_detail_cursor')"));
                    $paramlist = DB::select(DB::raw("FETCH ALL FROM org_user_detail_cursor"));  
                    return $paramlist;  
                });


                if(!is_null($user_details)){
                    $path = 'public/storage/uploads/profile_img/';
                    if($user_details[0]->is_password_created==1){
                        $passval=true;
                    }else{
                        $passval=false;
                    }
                    if($user_details[0]->relationship_typ_cd!=''){
                        $relationtype=explode("_",$user_details[0]->relationship_typ_cd);
                    
                        $role=$user_details[0]->org_user_typ_cd." ".$relationtype[1];
                    }else{
                        $role=$user_details[0]->org_user_typ_cd;
                    }
                    $datamerge=array(
                                        "userId"=>$user_details[0]->user_id,
                                        "fullName"=> $user_details[0]->user_name,
                                        "email"=> $user_details[0]->email,
                                        "phoneNo"=> $user_details[0]->mobile_nbr,
                                        "role"=> $role,
                                        "age"=> $user_details[0]->age,
                                        "profileImage"=> $user_details[0]->small_profile_picture_name,
                                        "gender"=> $user_details[0]->gender,
                                        "street_nbr"=> $user_details[0]->street_nbr,
                                        "street_name"=> $user_details[0]->street_name,
                                        "bldg_name"=> $user_details[0]->bldg_name,
                                        "city_name"=> $user_details[0]->city_name,
                                        "city_cd"=> $user_details[0]->city_cd,
                                        "zone_name"=> $user_details[0]->zone_name,
                                        "zone_cd"=> $user_details[0]->zone_cd,
                                        "district_name"=> $user_details[0]->district_name,
                                        "district_cd"=> $user_details[0]->district_cd,
                                        "state_name"=> $user_details[0]->state_name,
                                        "state_cd"=> $user_details[0]->state_cd,
                                        "country_name"=> $user_details[0]->country_name,
                                        "country_cd"=> $user_details[0]->country_cd,
                                        "profileImagePath"=> $path,
                                        "isPasswordCreated"=> $passval
                                                                             
                                    );
                            return response()->json(['status'=>1,'message'=>'Success','userInfo'=>$datamerge]);

                }else{

                    return response()->json(['status'=>0,'message'=>'No data found','userInfo'=>null]);

                }

    }

    

    public function uploadProfileImage(Request $request)
    {
                #validate userid and language
                $validator= Validator::make($request->all(), [
                            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                            'userId' => 'required|max:10|regex:/[0-9]/i'  
                ]);
                if ($validator->fails()) {
                    
                    $errors = $validator->errors();
                    foreach ($errors->all() as $message) {
                        return response()->json(['status'=>0,'message'=>$message,'userInfo'=>null]);

                    }
                }
                $upload_file=$request->file('profile_img');
                $id=$request->get('userId');
                $language=$request->get('languageCode');
                
                if(!empty($upload_file))
                {
                            $input = $id."_".time()."_".$upload_file->getClientOriginalName();
                            $input = str_replace(' ', '', $input);
                            $large_image=$input;
                            $destinationPath = 'storage/uploads/profile_img';
                            $upload_file->move($destinationPath, $input);
                            // open an image file
                            $img = Image::make($destinationPath."/".$input);
                            #resize image
                            $img->resize(200, 200);
                    
                            $img->save($destinationPath."/resize_".$input);

                            $finalPath = url('/').'/'.$destinationPath;
                               
                            $new_val        = "resize_".$input;
                                                    
                            #update profile image using sp
                            $userPreImage =  DB::transaction(function ($paramlist) use ($id,$large_image,$new_val)
                            {
                                $paramlist = DB::select(DB::raw('BEGIN'));
                                $paramlist = DB::select(DB::raw("CALL update_profile_photo($id,'".$large_image."','".$new_val ."','user_profile_detail_cursor')"));
                                $paramlist = DB::select(DB::raw("FETCH ALL FROM user_profile_detail_cursor"));  
                                return $paramlist;  
                            });


                            //print_r($userPreImage);
                            if($userPreImage){
                                
                                 $user_details =  DB::transaction(function ($paramlist) use ($id)
                                {
                                    $paramlist = DB::select(DB::raw('BEGIN'));
                                    $paramlist = DB::select(DB::raw("CALL get_user_details('".$id."','org_user_detail_cursor')"));
                                    $paramlist = DB::select(DB::raw("FETCH ALL FROM org_user_detail_cursor"));  
                                    return $paramlist;  
                                });


                                //print_r($user_details);
                                if(!is_null($user_details)){
                                    $path = 'public/storage/uploads/profile_img/';
                                    if($user_details[0]->is_password_created==1){
                                        $passval=true;
                                    }else{
                                        $passval=false;
                                    }
                                    if($user_details[0]->relationship_typ_cd!=''){
                                        $relationtype=explode("_",$user_details[0]->relationship_typ_cd);
                                    
                                        $role=$user_details[0]->org_user_typ_cd." ".$relationtype[1];
                                    }else{
                                        $role=$user_details[0]->org_user_typ_cd;
                                    }

                                    $datamerge=array(
                                                        "userId"=>$user_details[0]->user_id,
                                                        "fullName"=> $user_details[0]->user_name,
                                                        "email"=> $user_details[0]->email,
                                                        "phoneNo"=> $user_details[0]->mobile_nbr,
                                                        "role"=> $role,
                                                        "age"=> $user_details[0]->age,
                                                        "profileImage"=> $user_details[0]->small_profile_picture_name,
                                                        "gender"=> $user_details[0]->gender,
                                                        "street_nbr"=> $user_details[0]->street_nbr,
                                                        "street_name"=> $user_details[0]->street_name,
                                                        "bldg_name"=> $user_details[0]->bldg_name,
                                                        "city_name"=> $user_details[0]->city_name,
                                                        "city_cd"=> $user_details[0]->city_cd,
                                                        "zone_name"=> $user_details[0]->zone_name,
                                                        "zone_cd"=> $user_details[0]->zone_cd,
                                                        "district_name"=> $user_details[0]->district_name,
                                                        "district_cd"=> $user_details[0]->district_cd,
                                                        "state_name"=> $user_details[0]->state_name,
                                                        "state_cd"=> $user_details[0]->state_cd,
                                                        "country_name"=> $user_details[0]->country_name,
                                                        "country_cd"=> $user_details[0]->country_cd,
                                                        "profileImagePath"=> $path,
                                                        "isPasswordCreated"=> $passval
                                                                                            
                                                    );
                                            return response()->json(['status'=>1,'message'=>'Success','languagecode'=>$language,'userInfo'=>$datamerge]);
                                }
                                else {
                                    return response()->json(['status'=>0,'message'=>'Profile picture update request failed','languagecode'=>$language,'userInfo'=>null]);

                                  
                                }
                        }

                    } else{

                         return response()->json(['status'=>0,'message'=>'Please upload profile picture','languagecode'=>$language,'userInfo'=>null]);


                    }     
    }

    public function forgotPasswdEmailChk(Request $request)
    {
                        #validate language and email
                        $validator= Validator::make($request->all(), [
                                        
                            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                            'email' => 'required|email|max:255|regex:/(.+)@(.+)\.(.+)/i',  
                            
                        ]);
                        if ($validator->fails()) {
                            
                            $errors = $validator->errors();
                            foreach ($errors->all() as $message) {
                                return response()->json(['status'=>0,'message'=>$message,'id'=>'','otp'=>'','languageCode'=>'']);

                            }
                        }
                        $user = DB::table('users')->select('*')->where('email', $request->email)->first(); 
                        if($user==null){
                            return response()->json(['status'=>0,'message' => 'Email does not exist in DB.','id'=>null,'otp'=>null,'languageCode'=>null]);

                        }
                        else if($user->status!="1"){
                            return response()->json(['status'=>0,'message'=>'Your account has been deleted, if you have any questions, please contact your administrator!','id'=>null,'otp'=>null,'languageCode'=>null]);
                        }
                        else if($user->password==""){
                            return response()->json(['status'=>0,'message' => 'Please activate your invite code before proceeding!','id'=>null,'otp'=>null,'languageCode'=>null]);
                        }
                        else{
                                $token=rand();
                                // Update user details table
                                $update= DB::update('update users set remember_token = ? where id = ?',
                                [
                                    $token,
                                    $user->id
                                ]);
                                
                                #send email with otp
                                $objDemo = new \stdClass();
                                $objDemo->subject = "Email OTP From PROWIZ";  
                                $objDemo->nameTo = $user->name;    
                                $objDemo->EmailBody = "Your OTP is ".$token;
                                $email = $user->email;;
                                //$email="enduetech.tanushree@gmail.com";
                                Mail::to($email)->bcc(['enduetech.tanushree@gmail.com','enduetech.shanawaz@gmail.com','enduetech.abinash@gmail.com'])->send(new SendEmail($objDemo));

                                
                                return response()->json(['status'=>1, 'message' => 'Success','id'=>$user->id,'otp'=>$token,'languageCode'=>$request->languageCode]);

                    }
                  
        }

        public function forgotPasswdOTPChk(Request $request)
        {
            #validate otp,userid
            $validator= Validator::make($request->all(), [
                'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                'userId' => 'required|max:10|regex:/[0-9]/i',
                'otp'=> 'required|regex:/[0-9]/i',

            ]);
            if ($validator->fails()) {
                
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                    return response()->json(['status'=>0,'message'=>$message,'userId'=> null,'languageCode'=>null,'otp'=>null]);

                }
            }
            #checked otp with token in db
            $user = DB::table('users')->select('*')->where('id', $request->userId)->where('remember_token', $request->otp)->first(); 
            
            if($user){
            
                return response()->json(['status'=>1,'message'=>'Success', 'userId'=> $request->userId,'languageCode'=>$request->languageCode]);
            }else{
                return response()->json(['status'=>0,'message'=>'Otp mismatched', 'userId'=> null,'languageCode'=>null,'otp'=>null]);

            }

        }


        public function deleteuser(Request $request)
        {
            
            $id=$request->get('userId');
            $language=$request->get('languageCode');
            $email=$request->get('email');
            $otp=$request->get('otp');


            if($otp==''){
                     $dataresponse=LoginController::forgotPasswdEmailChk($request);
                     if($dataresponse){
                        return response()->json(['status'=>1,'message'=>'Email Sent', 'userId'=> $request->userId,'languageCode'=>$request->languageCode]);
                     }

            }else{   
                    
                        $user = DB::table('users')->select('*')->where('id', $request->userId)->where('remember_token', $request->otp)->first(); 
                        
                       
                        if($user){
                                    $uid=$user->id;
                                    $uname=$user->name;
                                     
                                    $result = DB::select(DB::raw('SELECT delete_user_account_sp(?, ?, ?)'), [$id, $uname, $uid]);

                                    if($result[0]->delete_user_account_sp==1){
                    
                                        return response()->json(['status'=>1,'message'=>'The user has been deleted successfully', 'userId'=> $request->userId,'languageCode'=>$request->languageCode]);
                                    }else{
                                        return response()->json(['status'=>0,'message'=>'Not Deleted', 'userId'=> null,'languageCode'=>null,'otp'=>null]);

                                    }
                        }else{

                            return response()->json(['status'=>0,'message'=>'Otp Mismatched', 'userId'=> null,'languageCode'=>null,'otp'=>null]);

                        }

                    
            }

        }
    



}
