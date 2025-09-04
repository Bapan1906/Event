<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use DB;
//use App\Terms;

class SurveyAnswerSubmitController extends Controller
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
            "algo_type"=>'required|regex:/[a-zA-z]/i',
            "question_key"=>'required|regex:/[0-9]/i'
      
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);

                }
        }else{

                $code=$request->get('org_key');
                $answers=$request->get('answers');
                $language=strtoupper($request->get('languageCode'));
                $userid=$request->get('userId');
                $questionnaire_set_key=$request->get('questionnaire_set_key');
                $instance_key=$request->get('instance_key');
                $schedule_key=$request->get('schedule_key');
                $respondent_key=$request->get('respondent_key');
                $algo_type=$request->get('algo_type');
                $overallcomment=$request->get('overallcomment');
                if($overallcomment==''){
                    $overallcomment=null;
                }else{
                    $overallcomment= $overallcomment;
                }
                $question_key=$request->get('question_key');
                $key=0;
                if($algo_type=='RANDOM'){
                    $algo_type='R';
                }else if($algo_type=='SEQUENTIAL'){
                    $algo_type='S';
                }else if($algo_type=='DIALOGFLOW'){
                    $algo_type='D';
                }else if($algo_type=='DIALOGFLOW_CHATBOT'){
                    $algo_type='D';
                }
                $responsedate=date('Y-m-d H:m:i');
                $option1=null;
                $option2=null;
                $option3=null;
                $option4=null;
                $option5=null;
                $option6=null;
                $remark1=null;
                $remark2=null;
                $remark3=null;
                $remark4=null;
                $remark5='null';
                $remark6=null;
                $comment="WEBAPP";
                $select_key=0;
                $value=0;

                if($answers!=''){
                   
                    foreach($answers as $answer){
                        $key++;
                        if($answer['ischecked']==true){
                          $select_key=$key; 


                        
                        
                         $selectkey='option'.$key;
                         if($answer['answer']!=''){  
                              $$selectkey =1;
                          }else{
                            $$selectkey ='';
                          }
                          $value=$answer['option_weight'];
                          $selectremark='remark'.$key; 
                          if($answer['answercomment']!=''){
                              $$selectremark=$answer['answercomment'];
                          }else{
                              $$selectremark=null;
                          }
                          }

                    }
                     


                          $survey_details=  DB::transaction(function ($dd) use ($code,$respondent_key,$select_key,$schedule_key,$value,$question_key,$option1,$option2,$option3,$option4,$option5,$remark1,$remark2,$remark3,$remark4,$remark5,$remark6,$option6,$instance_key,$responsedate,$questionnaire_set_key,$language,$comment,$overallcomment) {

                                    
                                $dd = DB::select(DB::raw('BEGIN'));
                                $dd = DB::select(DB::raw("call add_org_interaction_response_sp(".$schedule_key.",".$instance_key.",".$respondent_key.",".$questionnaire_set_key.",".$question_key.",".$select_key.",'".$option1."','".$option2."','".$option3."','".$option4."','".$option5."','".$option6."',".$value.",'".$remark1."','".$remark2."','".$remark3."','".$remark4."','".$remark5."','".$remark6."','".$overallcomment."','".$comment."',".$code.")"));
                                 
                                return $dd;  
                             }); 


                }

               
                
                 if(!is_null($survey_details)) {
                                                  
                      return response()->json(['status'=>1,'message'=>'Success']);

                 }else{

                      return response()->json(['status'=>0,'message'=>'Server error']);

                 }

              // print_r($survey_details);
            
        }

    }

     public function botshow(Request $request)
    {   
        
                $code=$request->get('org_key');
                $answer=$request->get('answer');
                $language=strtoupper($request->get('languageCode'));
                $userid=$request->get('userId');
                $questionnaire_set_key=$request->get('questionnaire_set_key');
                $instance_key=$request->get('instance_key');
                $schedule_key=$request->get('schedule_key');
                $respondent_key=$request->get('respondent_key');
                $algo_type=$request->get('algo_type');
                $overallcomment=$request->get('overallcomment');
                if($overallcomment==''){
                    $overallcomment='null';
                }else{
                    $overallcomment= $overallcomment;
                }
                $question_key=$request->get('question_key');
                $key=0;
                if($algo_type=='RANDOM'){
                    $algo_type='R';
                }else if($algo_type=='SEQUENTIAL'){
                    $algo_type='S';
                }else if($algo_type=='DIALOGFLOW'){
                    $algo_type='D';
                }else if($algo_type=='DIALOGFLOW_CHATBOT'){
                    $algo_type='D';
                }
                $responsedate=date('Y-m-d H:m:i');
                
                $remark1=null;
                $remark2=null;
                $remark3=null;
                $remark4=null;
                $remark5=null;
                $remark6=null;
                $comment="WEBAPP";
                $select_key=$answer;
                $value=0;

                if($answer!=''){
                    if(strpos($answer,1)==true){
                        $option1=1;
                        $value=$request->get('option_weight1');
                    }else{
                        $option1=null;

                    }
                    if(strpos($answer,2)==true){
                        $option2='1';
                        $value=$request->get('option_weight2');
                    }else{
                        $option2=null;
                    }
                   
                    if(strpos($answer,3)==true){
                        $option3=1;
                        $value=$request->get('option_weight3');
                    }else{
                        $option3=null;
                    }
                   
                    if(strpos($answer,4)==true){
                        $option4=1;
                        $value=$request->get('option_weight4');
                    }else{
                        $option4=null; 
                    }
                   
                    if(strpos($answer,5)==true){
                        $option5=1;
                        $value=$request->get('option_weight5');
                    }else{
                        $option5=null;
                    }
                   
                    if(strpos($answer,6)==true){
                        $option6=1;
                        $value=$request->get('option_weight6');
                    }else{
                        $option6=null;
                    }
                   
                   
                   


                          $survey_details=  DB::transaction(function ($dd) use ($code,$respondent_key,$select_key,$schedule_key,$value,$question_key,$option1,$option2,$option3,$option4,$option5,$remark1,$remark2,$remark3,$remark4,$remark5,$remark6,$option6,$instance_key,$responsedate,$questionnaire_set_key,$language,$comment,$overallcomment) {

                                    
                                    
                                $dd = DB::select(DB::raw('BEGIN'));
                                $dd = DB::select(DB::raw("call add_org_interaction_response_sp(".$schedule_key.",".$instance_key.",".$respondent_key.",".$questionnaire_set_key.",".$question_key.",".$select_key.",'".$option1."','".$option2."','".$option3."','".$option4."','".$option5."','".$option6."',".$value.",'".$remark1."','".$remark2."','".$remark3."','".$remark4."','".$remark5."','".$remark6."','".$overallcomment."','".$comment."',".$code.")"));
                                 
                                return $dd;  
                             }); 
                            
                            // $dd = DB::select(DB::raw("call add_org_interaction_response_sp(".$schedule_key.",".$instance_key.",".$respondent_key.",".$questionnaire_set_key.",".$question_key.",".$select_key.",'".$option1."','".$option2."','".$option3."','".$option4."','".$option5."','".$option6."',".$value.",'".$remark1."','".$remark2."','".$remark3."','".$remark4."','".$remark5."','".$remark6."','".$overallcomment."','".$comment."',".$code.")"));
                                 

                }

               
                
                 if(!is_null($survey_details)) {
                                                  
                      return response()->json(['status'=>1,'message'=>""]);

                 }else{

                      return response()->json(['status'=>0,'message'=>'Server error']);

                 }

              // print_r($survey_details);
            
        }

    
}
    
    

