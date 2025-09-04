<?php
namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use DB;
//use App\Terms;

class WhatsappQuestionController extends Controller
{
    
    public function show(Request $request)
    {   
        $validator= Validator::make($request->all(), [
            
            "userId" => 'required|max:12|regex:/[0-9]/i'

        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);
                }
        }else{

                $question_key=array();
                $userid=$request->get('userId');
                if(strlen($userid)>10){
                   $userid=substr($userid,2,10);
                }

                $seldata=DB::table('pre_candidates')->select('id','org_key')->where('mobile_nbr',$userid)->first();

                if($seldata !== null) {
                       $id = $seldata->id;
                       $org_key=$seldata->org_key;
                       $dataanswer= DB::table('dwe_candidate_interaction_response')->select('question_key')->where('respondent_key',$id)->get();
                     if(!is_null($dataanswer)) {
                              foreach($dataanswer as $answer){
                                $question_key[]=$answer->question_key;

                              }
                        }      
               

                $survey_details = DB::table('dwr_pre_onboarding_questionnaire')->select('question_key','question_title','answer_typ_cd','option_a_title','option_b_title','option_c_title','option_d_title','option_e_title','option_a_weight','question_msg','option_b_weight','option_c_weight','option_d_weight','option_e_weight')->orderBy('question_key', 'ASC')->whereNotIn('question_key', $question_key)->limit(1)->get();

               //print_r($survey_details);    
               // exit();
               $datamerge=array();
                if(count($survey_details)==0){
                    $datamerge=array();
                    //echo $id;
                   
                    $chkdate= DB::table('dwe_candidate_interaction_response')->select('option_a_remark','response_dt')->orderBy('response_dt', 'DESC')->where('respondent_key',$id)->get();

                   if(!is_null($chkdate)) {

						foreach($chkdate as $valuechk) {

							  //$resignationdate=$valuechk->option_a_remark;
							  $resignationdate=$valuechk->option_a_remark;
							  $response_dt=date('Y-m-d',strtotime($valuechk->response_dt));

							  $dataupdate = DB::table('pre_candidates')
											->where('id', $id)
											->update(['is_selected' => true,'survey_final_response_date'=>"$response_dt"]);

						}
                    }                    

                    return response()->json(['status'=>0,'message'=>'Survey Completed Successfully','surveylist'=>$datamerge]);

                }else{
                 if(!is_null($survey_details)) {
                          foreach($survey_details as $survey){
                                    if(!in_array($survey->question_key, $question_key)){
                                            $datamerge[]=array(
                                              
                                               "userId"=>$request->get('userId'),
                                               "org_key"=>$org_key,
                                              
                                               "question_key"=>$survey->question_key,  
                                               "question_msg"=>$survey->question_msg,
                                              
                                               "ui_control_typ_cd"=>$survey->answer_typ_cd, 
                                               "question_title"=>$survey->question_title, 
                                               "answers"=>array(["answer"=>$survey->option_a_title,"option_weight"=> $survey->option_a_weight],["answer"=>$survey->option_b_title,"option_weight"=> $survey->option_b_weight],["answer"=>$survey->option_c_title,"option_weight"=> $survey->option_c_weight],["answer"=>$survey->option_d_title,"option_weight"=> $survey->option_d_weight],["answer"=>$survey->option_e_title,"option_weight"=> $survey->option_e_weight])

                                           );
                                         }   
                               


                          }
                      return response()->json(['status'=>1,'message'=>'Success','surveylist'=>$datamerge]);

                 }else{

                      return response()->json(['status'=>0,'message'=>'No data found','surveylist'=>null]);

                 }

             }



                    } else {

                       return response()->json(['status'=>0,'message'=>'No data found','surveylist'=>null]);

                        
                    }
                 
                   

              // print_r($survey_details);
            
        }

    }




    public function showfirstmessage(Request $request)
    {   
        $validator= Validator::make($request->all(), [
            
            "userId" => 'required|max:12|regex:/[0-9]/i'
          

              
        ]);   
        
        if ($validator->fails()) {
                $errors = $validator->errors();
                foreach ($errors->all() as $message) {
                     return response()->json(['status'=>0,'message'=>$message,'surveylist'=>null]);


                }
        }else{

                $question_key=array();
                $userid=$request->get('userId');
                if(strlen($userid)>10){
                   $userid=substr($userid,2,10);
                }
            

                $seldata=DB::table('pre_candidates')->select('id','org_key')->where('mobile_nbr',$userid)->first();

                if($seldata !== null) {
                       $id = $seldata->id;
                       $org_key=$seldata->org_key;
                       $dataanswer= DB::table('dwe_candidate_interaction_response')->select('question_key')->where('respondent_key',$id)->where('response_score',1)->get();
                     if(!is_null($dataanswer)) {
                               return response()->json(['status'=>1,'message'=>'startprevious','surveylist'=>null]);


                              }else{

                                return response()->json(['status'=>1,'message'=>'startnow','surveylist'=>null]);

                              }
                        }      
                else {

                       return response()->json(['status'=>0,'message'=>'No data found','surveylist'=>null]);

                        
                    }
                 
                   

              // print_r($survey_details);
            
        }

    }
}
    
    

