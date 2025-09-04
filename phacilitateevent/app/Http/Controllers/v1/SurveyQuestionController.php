<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use DB;


class SurveyQuestionController extends Controller
{
    
    public function show(Request $request)
    {   
        $validator= Validator::make($request->all(), [
            "languageCode"=>'required|max:3|regex:/[a-zA-z]/i',  
            "org_key" => 'required|regex:/[0-9\-]{2,50}/|max:50',
            "userId" => 'required|max:10|regex:/[0-9]/i',
            "instance_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
            "questionnaire_set_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
            "schedule_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
            "respondent_key"=>'required|regex:/[0-9\-]{1,50}/|max:50',
            "algo_type"=>'required|regex:/[a-z _A-z\-]/i' 

              
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);

                }
        }else{

                $code=$request->get('org_key');
                $language=strtoupper($request->get('languageCode'));
                $userid=$request->get('userId');
                $questionnaire_set_key=$request->get('questionnaire_set_key');
                $instance_key=$request->get('instance_key');
                $schedule_key=$request->get('schedule_key');
                $respondent_key=$request->get('respondent_key');
                $algo_type=$request->get('algo_type');
                $datamerge=array();

                if($algo_type=='RANDOM'){
                    $algo_type='R';
                }else if($algo_type=='SEQUENCIAL'){
                    $algo_type='S';
                }else if($algo_type=='DIALOGFLOW_CHATBOT'){
                    $algo_type='D';
                }else if($algo_type=='DIALOGFLOW'){
                    $algo_type='D';
                }
               
                /*Survey question set with answer options*/
                $survey_details=  DB::transaction(function ($dd) use ($code,$algo_type,$respondent_key,$schedule_key,$instance_key,$questionnaire_set_key,$language) {

                        
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call get_org_survey_next_question(".$code.",'".$algo_type."',".$respondent_key.",".$schedule_key.",".$instance_key.",".$questionnaire_set_key.",'".$language."','next_question_cursor')"));
                    $dd = DB::select(DB::raw("FETCH ALL FROM next_question_cursor"));   
                    return $dd;  
                 }); 

               
                if(count($survey_details)==0){
                     $datamerge=array();

                      return response()->json(['status'=>1,'message'=>'Survey Completed Successfully','surveylist'=>$datamerge]);

                }else{
                 if(!is_null($survey_details)) {
                          foreach($survey_details as $survey){
                                            $datamerge[]=array(
                                               "languageCode"=>$request->get('languageCode'),
                                               "userId"=>$request->get('userId'),
                                               "questionnaire_set_key"=>$request->get('questionnaire_set_key'),
                                               "instance_key"=>$request->get('instance_key'),
                                               "schedule_key"=>$request->get('schedule_key'),
                                               "respondent_key"=>$request->get('respondent_key'),
                                               "algo_type"=>$request->get('algo_type'),

                                               "question_key"=>$survey->question_key,  
                                               "subject_area_key"=>$survey->subject_area_key,  
                                               "primary_twin_element_group_key"=>$survey->primary_twin_element_group_key,    
                                               "primary_twin_element_key"=>$survey->primary_twin_element_key,  
                                               "secondary_twin_element_group_key"=>$survey->secondary_twin_element_group_key,  
                                               "secondary_twin_element_key"=>$survey->secondary_twin_element_key,  
                                               "ui_control_typ_cd"=>$survey->ui_control_typ_cd, 
                                               "question_title"=>$survey->question_title, 
                                               "max_score"=>$survey->max_score, 
                                               "min_score"=>$survey->min_score,
                                               "curr_ind"=>$survey->curr_ind,
                                               "org_key"=>$survey->org_key,
                                               "wrhs_id"=>$survey->wrhs_id,
                                               "option_remark_ind"=>intval($survey->option_remark_ind),
                                               "overall_remark_ind"=>$survey->overall_remark_ind,
                                               "answers"=>array(["answer"=>$survey->option_a_title,"option_weight"=> $survey->option_a_weight],["answer"=>$survey->option_b_title,"option_weight"=> $survey->option_b_weight],["answer"=>$survey->option_c_title,"option_weight"=> $survey->option_c_weight],["answer"=>$survey->option_d_title,"option_weight"=> $survey->option_d_weight],["answer"=>$survey->option_e_title,"option_weight"=> $survey->option_e_weight],["answer"=>$survey->option_f_title,"option_weight"=> $survey->option_f_weight])

                                           );
                               


                          }
                      return response()->json(['status'=>1,'message'=>'Success','surveylist'=>$datamerge]);

                 }else{

                      return response()->json(['status'=>0,'message'=>'No data found','surveylist'=>null]);

                 }

             }

              
            
        }

    }
}
    
    

