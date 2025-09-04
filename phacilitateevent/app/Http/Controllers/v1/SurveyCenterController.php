<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;

class SurveyCenterController extends Controller
{
    
    public function index(Request $request)
    {   
        $validator= Validator::make($request->all(), [
                        "languageCode"=>'required|max:3|regex:/[a-zA-z]/i',  
                        "org_key" => 'required|regex:/[0-9\-]{2,50}/|max:50',
                        "userId" => 'required|max:10|regex:/[0-9]/i'
                                            
                  
                     ]);   
            
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'history_list'=>null]);

                }
        }else{

                $org_key=$request->get('org_key');
                $language=strtoupper($request->get('languageCode'));
                $userid=$request->get('userId');
                $startdate=$request->get('start_date');
                $enddate=$request->get('end_date');
                $showdata='C';
                $history_date=array();
                $responsedate='';

                /*Employee Survey history datewise*/                
                $survey_details=  DB::transaction(function ($dd) use ($org_key,$userid,$startdate,$enddate,$showdata) {

                        
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call get_org_employee_wise_survey_list_by_date(".$org_key.",".$userid.",'".$showdata."','".$startdate."','".$enddate."','survey_status_cursor')"));
                    $dd = DB::select(DB::raw("FETCH ALL FROM survey_status_cursor"));   
                    return $dd;  
                 }); 
            

                 if(!is_null($survey_details) && count($survey_details)>0) {
                          foreach($survey_details as $survey){
                                if($responsedate!=$survey->last_response_dt){
                                	
                                $datamerge=array(); 
                                }
                                   
                                    $datamerge[]=array(
                                                           "start_dt"=>$survey->start_dt,  
                                                           "end_dt"=>$survey->end_dt,  
                                                           "emp_key"=>$survey->emp_key,    
                                                           "schedule_title"=>$survey->schedule_title,  
                                                           "schedule_key"=>$survey->schedule_key,  
                                                           "instance_key"=>$survey->instance_key,  
                                                           "org_key"=>$org_key, 
                                                           "userId"=>$userid, 
                                                           "response_status"=>$survey->response_status,
                                                           "questionnaire_set_key"=>$survey->questionnaire_set_key,
                                                           "is_from_survey_center"=>true

                                                       );
                                    

                                    //  if($responsedate!=$survey->last_response_dt){
                                    //         //$history_date[]=array();
                                    //         $history_date[]=array("date"=>$survey->last_response_dt,"history_data"=>$datamerge);
                                    //         $datamerge=array();
                                    
                                    // }
                                    // else 
                                    if($responsedate==$survey->last_response_dt){
                                            $history_date=array();
                                            $history_date[]=array("date"=>$survey->last_response_dt,"history_data"=>$datamerge);
                                            //$datamerge=array();
                                            
                                    
                                    }else{

                                            $history_date[]=array("date"=>$survey->last_response_dt,"history_data"=>$datamerge);
                                            //$datamerge=array(); 
                                    }

                                    $responsedate=$survey->last_response_dt;

                                }

                         

                         
                      return response()->json(['status'=>1,'message'=>'Success', 'history_list'=>$history_date]);

                 }else{

                      return response()->json(['status'=>0,'message'=>'No data found','history_list'=>null]);

                 }

              // print_r($survey_details);
            
        }

    }






    public function responsedata(Request $request)
    {   
        $validator= Validator::make($request->all(), [
                        "languageCode"=>'required|max:3|regex:/[a-zA-z]/i',  
                        "org_key" => 'required|regex:/[0-9\-]{2,50}/|max:50',
                        "userId" => 'required|max:10|regex:/[0-9]/i',
                        "instance_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
                        "questionnaire_set_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
                        "schedule_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
                        
                  
                     ]);   
            
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);

                }
        }else{

                $org_key=$request->get('org_key');
                $language=strtoupper($request->get('languageCode'));
                $userid=$request->get('userId');
                $questionnaire_set_key=$request->get('questionnaire_set_key');
                $instance_key=$request->get('instance_key');
                $schedule_key=$request->get('schedule_key');
                
                /*Survey history with question and answers*/
                $survey_details=  DB::transaction(function ($dd) use ($org_key,$userid,$schedule_key,$instance_key,$questionnaire_set_key) {

                        
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call get_org_survey_response_sp(".$org_key.",".$userid.",".$schedule_key.",".$instance_key.",".$questionnaire_set_key.",'survey_answer_cursor')"));
                    $dd = DB::select(DB::raw("FETCH ALL FROM survey_answer_cursor"));   
                    return $dd;  
                 }); 

            

                 if(!is_null($survey_details) && count($survey_details)>0) {
                          foreach($survey_details as $survey){
                                if($survey->option_a_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_a_title,
                                                    "option_a_remark"=>$survey->option_a_remark

                                                   );
                                }
                                if($survey->option_b_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_b_title,
                                                    "option_a_remark"=>$survey->option_b_remark

                                                   );
                                }
                                if($survey->option_c_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_c_title,
                                                    "option_a_remark"=>$survey->option_c_remark

                                                   );
                                }
                                if($survey->option_d_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_d_title,
                                                    "option_a_remark"=>$survey->option_d_remark

                                                   );
                                }
                                if($survey->option_e_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_e_title,
                                                    "option_a_remark"=>$survey->option_e_remark

                                                   );
                                }
                                if($survey->option_f_response==1){
                                    $answers[]=array(

                                                    "answer"=>$survey->option_f_title,
                                                    "option_a_remark"=>$survey->option_f_remark

                                                   );
                                }

                                $answer[]=array(


                                            );
                                $datamerge[]=array(

                                                       "survey_activation_dt"=>$survey->survey_actication_dt,  
                                                       "survey_completion_dt"=>$survey->survey_completion_dt,  
                                                       "question_key"=>$survey->question_key,    
                                                       "question_title"=>$survey->question_title,  
                                                       "ui_control_typ_cd"=>$survey->ui_control_typ_cd,
                                                       "answers"=>$answers,  
                                                       "answer_typ_cd"=>$survey->answer_typ_cd,  
                                                       "response_score"=>$survey->response_score, 
                                                       "overall_remark"=>$survey->overall_remark,

                                                   );

                                $answers=array();


                          }
                         
                      return response()->json(['status'=>1,'message'=>'Success', 'surveylist'=>$datamerge]);

                 }else{

                      return response()->json(['status'=>0,'message'=>'No data found','surveylist'=>null]);

                 }

              
            
        }

    }
}
    
    

