<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;


class LeaveAllController extends Controller
{
    
   
    function index(Request $request){
        $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'requested_by'=>null,'your_request'=>null]);

                }
        } else{

                        $org_key=$request->get('org_key');
                        $language=strtoupper($request->get('languageCode'));
                        $userid=$request->get('userId');
                        $leavemrg=array();
                        $leave=array();

                        /*Employee own leave status */
                        $leave_details=  DB::transaction(function ($dd) use ($org_key,$userid) {

                                
                            $dd = DB::select(DB::raw('BEGIN'));
                            $dd = DB::select(DB::raw("call get_org_emp_leave_status_sp(null,".$userid.",".$org_key.",2,'leave_status_cursor')"));
                            $dd = DB::select(DB::raw("FETCH ALL FROM leave_status_cursor"));   
                            return $dd;  
                        }); 

                        /*Employee leave status and detail viewed on manager dashboard*/
                        $leave_details_mgr=  DB::transaction(function ($dd) use ($org_key,$userid) {

                                
                            $dd = DB::select(DB::raw('BEGIN'));
                            $dd = DB::select(DB::raw("call get_org_emp_leave_status_under_mgr_sp(null,null,".$userid.",".$org_key.",'leave_status_cursor')"));
                            $dd = DB::select(DB::raw("FETCH ALL FROM leave_status_cursor"));   
                            return $dd;  
                        }); 

                           
                                        if((!is_null($leave_details) && count($leave_details)>0))
                                        {
                                                foreach($leave_details as $leavedata)
                                                {           if($leavedata->approver_remark!='')
                                                            {

                                                                    $remark[]=array(

                                                                                    "remark_by"=>$leavedata->approver_user_name,
                                                                                    "remark"=>$leavedata->approver_remark,
                                                                                    "remark_time"=>date('Y-m-d H:i:s',strtotime($leavedata->last_updt_dt))
                                                                                    
                                                                                   );
                                                            } else{
                                                                $remark=array();
                                                            }       
                                                            $leave[]=array(

                                                                            "leave_request_key"=>$leavedata->leave_request_key,
                                                                            "leave_request_dt"=>$leavedata->leave_request_dt,
                                                                            "leave_type_cd"=>str_replace("_"," ",$leavedata->leave_type_cd),
                                                                            "from_dt"=>$leavedata->from_dt,
                                                                            "to_dt"=>$leavedata->to_dt,
                                                                            "leave_request_status"=>$leavedata->leave_request_status,
                                                                            "leave_approved_dt"=>$leavedata->leave_approved_dt,
                                                                            "user_name"=>$leavedata->user_name,
                                                                            "approver_user_key"=>$leavedata->approver_user_key,
                                                                            "request_from_id"=>$leavedata->user_key,
                                                                            "remark_list"=>$remark
                                                                            
                                                                           );

                                                          
                                                            $remark=array();
                                                }

                                            }    


                                            if(!is_null($leave_details_mgr) && count($leave_details_mgr)>0)
                                            {
                                                    foreach($leave_details_mgr as $leave_mgr)
                                                    {           if($leave_mgr->approver_remark!='')
                                                                {

                                                                        $remarkmrg[]=array(

                                                                                        "remark_by"=>$leave_mgr->approver_user_name,
                                                                                        "remark"=>$leave_mgr->approver_remark,
                                                                                        "remark_time"=>date('Y-m-d H:i:s',strtotime($leave_mgr->last_updt_dt))
                                                                                        
                                                                                    );
                                                                } else{
                                                                    $remarkmrg=array();
                                                                }       
                                                                $leavemrg[]=array(
                                                                                "leave_request_key"=>$leave_mgr->leave_request_key,
                                                                                "leave_request_dt"=>$leave_mgr->leave_request_dt,
                                                                                "leave_type_cd"=>str_replace("_"," ",$leave_mgr->leave_type_cd),
                                                                                "from_dt"=>$leave_mgr->from_dt,
                                                                                "to_dt"=>$leave_mgr->to_dt,
                                                                                "leave_request_status"=>$leave_mgr->leave_request_status,
                                                                                "leave_approved_dt"=>$leave_mgr->leave_approved_dt,
                                                                                "user_name"=>$leave_mgr->user_name,
                                                                                "approver_user_key"=>$leave_mgr->approver_user_key,
                                                                                "request_from_id"=>$leave_mgr->user_key,
                                                                                "remark_list"=>$remarkmrg

                                                                                
                                                                               );
                                                                $remark=array();
                                                    }

                                            } 

                                            return response()->json(['status'=>1,'message'=>'Success','requested_by'=>$leavemrg,'your_request'=>$leave]);

                    


        }       

    }

 function requestleave(Request $request){
    $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i',
            'leave_request_key'=>'required|max:10|regex:/[0-9]/i',
            'approver_user_key'=>'required|max:10|regex:/[0-9]/i',

              
        ]);   
        
        if ($validator->fails()) {
                    $errors = $validator->errors();
                    foreach ($errors->all() as $message) {
                         return response()->json(['status'=>0,'message'=>$message,'requested_by'=>null,'your_request'=>null]);

                    }
        } else{
                    $org_key=$request->get('org_key');
                    $language=strtoupper($request->get('languageCode'));
                    $userid=$request->get('userId');
                    $leave_request_key=$request->get('leave_request_key');
                    $approver_user_key= $request->get('approver_user_key');  
                    $leave_approved_dt= $request->get('leave_approved_dt');  
                    $remark= $request->get('remark');  
                    $status= $request->get('status');  
                    $wrhs_id=1;
                    $leavemrg=array();
                    $leave=array();
                    /*Approved or declined leave by manager*/
                    $leave_details_mgr=  DB::transaction(function ($dd) use ($org_key,$userid,$leave_request_key,$approver_user_key,$status,$leave_approved_dt,$remark,$wrhs_id) {

                                
                            $dd = DB::select(DB::raw('BEGIN'));
                            $dd = DB::select(DB::raw("call sanction_emp_leave_sp(".$leave_request_key.",".$approver_user_key.",'".$status."','".$leave_approved_dt."','".$remark."',".$org_key.",".$wrhs_id.")"));

                    });  

                     /*After approving or declined display all leave details*/   
                     $leave_details_mgr=  DB::transaction(function ($dd) use ($org_key,$userid) {

                                
                            $dd = DB::select(DB::raw('BEGIN'));
                            $dd = DB::select(DB::raw("call get_org_emp_leave_status_under_mgr_sp(null,null,".$userid.",".$org_key.",'leave_status_cursor')"));
                            $dd = DB::select(DB::raw("FETCH ALL FROM leave_status_cursor"));   
                            return $dd;  
                        }); 


                     if(!is_null($leave_details_mgr) && count($leave_details_mgr)>0)
                                            {
                                                    foreach($leave_details_mgr as $leave_mgr)
                                                    {           if($leave_mgr->approver_remark!='')
                                                                {

                                                                        $remarkmrg[]=array(

                                                                                        "remark_by"=>$leave_mgr->approver_user_name,
                                                                                        "remark"=>$leave_mgr->approver_remark,
                                                                                        "remark_time"=>date('Y-m-d H:i:s',strtotime($leave_mgr->last_updt_dt))
                                                                                        
                                                                                    );
                                                                } else{
                                                                    $remarkmrg=array();
                                                                }       
                                                                $leavemrg[]=array(
                                                                                "leave_request_key"=>$leave_mgr->leave_request_key,
                                                                                "leave_request_dt"=>$leave_mgr->leave_request_dt,
                                                                                "leave_type_cd"=>str_replace("_"," ",$leave_mgr->leave_type_cd),
                                                                                "from_dt"=>$leave_mgr->from_dt,
                                                                                "to_dt"=>$leave_mgr->to_dt,
                                                                                "leave_request_status"=>$leave_mgr->leave_request_status,
                                                                                "leave_approved_dt"=>$leave_mgr->leave_approved_dt,
                                                                                "user_name"=>$leave_mgr->user_name,
                                                                                "approver_user_key"=>$leave_mgr->approver_user_key,
                                                                                "request_from_id"=>$leave_mgr->user_key,
                                                                                "remark_list"=>$remarkmrg

                                                                                
                                                                               );
                                                                $remark=array();
                                                    }

                                            } 

                                            return response()->json(['status'=>1,'message'=>'Success','requested_by'=>$leavemrg,'your_request'=>$leave]);




           } 


 }





}
    
    

