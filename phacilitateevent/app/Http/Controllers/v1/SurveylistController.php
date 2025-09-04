<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class SurveylistController extends Controller
{
    
    public function show(Request $request)
    {   
        $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);

                }
        }else{

                $org_key=$request->get('org_key');
                $language=$request->get('languageCode');
                $userid=$request->get('userId');
                $leave=array();
                
                /*Leave balance with leave details sp which will display on dashboard section*/
                $leave_details=  DB::transaction(function ($dd) use ($org_key,$userid) {

                        
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call get_org_emp_leave_balance_sp(null,null,null,".$userid.",".$org_key.",'leave_balance_cursor')"));
                    $dd = DB::select(DB::raw("FETCH ALL FROM leave_balance_cursor"));   
                    return $dd;  
                }); 
                  
                    foreach($leave_details as $leavedata){
                            $leave[]=array(

                                            "leave_entitled"=>$leavedata->leave_entitled,
                                            "leave_earned"=>$leavedata->leave_earned,
                                            "leave_taken"=>$leavedata->leave_taken,
                                            "leave_type_cd"=>$leavedata->leave_type_cd,
                                            "day_key"=>$leavedata->day_key,
                                            "fin_yr_key"=>$leavedata->fin_yr_key,
                                            "leave_encashed"=>$leavedata->leave_encashed,
                                            "closing_balance"=>$leavedata->closing_balance


                                           );
                    }

                    /*List of assigned survey*/
                    $survey_details=  DB::transaction(function ($dd) use ($org_key,$userid) {

                            
                        $dd = DB::select(DB::raw('BEGIN'));
                        $dd = DB::select(DB::raw("call get_survey_assessment_list(".$userid.",".$org_key.",'S','A','report_cursor')"));
                        $dd = DB::select(DB::raw("FETCH ALL FROM report_cursor"));   
                        return $dd;  
                     }); 

                   
               
//print_r($survey_details);
                
                    $hrs=date('H');
                          if($hrs>=12 && $hrs<=17)
                          {
                            $msg="Good Afternoon";
                          }elseif($hrs>=17 && $hrs<=21)
                          {
                            $msg="Good Evening";

                          }elseif($hrs>=21 && $hrs<=24)
                          {
                            $msg="Good Night";
                          }else{

                            $msg="Good Morning";
                          }          

                    if(!is_null($survey_details) && count($survey_details)>0) {
                              foreach($survey_details as $survey){
                                            $datamerge[]=array(

                                                               "schedule_key"=>$survey->schedule_key,  
                                                               "instance_key"=>$survey->instance_key,  
                                                               "respondent_key"=>$survey->respondent_key,    
                                                               "interaction_typ_cd"=>$survey->interaction_typ_cd,  
                                                               "questionnaire_set_key"=>$survey->questionnaire_set_key,  
                                                               "allocation_dt"=>$survey->allocation_dt,  
                                                               "schedule_start_date"=>$survey->schedule_start_date, 
                                                               "interaction_end_date"=>$survey->interaction_end_date, 
                                                               "no_of_questions_in_set"=>$survey->no_of_questions_in_set,  
                                                               "max_score"=>$survey->max_score, 
                                                               "questionnaire_set_type"=>$survey->questionnaire_set_type, 
                                                               "schedule_end_date"=>$survey->schedule_end_date,
                                                               "schedule_title"=>$survey->schedule_title,
                                                               "schedule_status"=>$survey->schedule_status,
                                                               "response_status"=>$survey->response_status
                                                            
                                                        );
                                    
                                

                              }
                             
                              
                          return response()->json(['status'=>1,'message'=>'Success', "greeting"=>$msg,"leave"=>$leave,'surveylist'=>$datamerge]);

                    }else{
                        if(count($leave_details)>0){
                              return response()->json(['status'=>1,'message'=>'leave data is available', "greeting"=>$msg,"leave"=>$leave,'surveylist'=>null]);


                        }else{

                              return response()->json(['status'=>0,'message'=>'No data found',"greeting"=>$msg,"leave"=>$leave,'surveylist'=>null]);
                         }

                    }

              
            
        }

    }
}
    
    

