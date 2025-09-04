<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class EngatiApiController extends Controller
{
    public function fetchDataResponses(Request $request)
    {

                /*fetch userid using botid,apikey,customerid*/
                $validator= Validator::make($request->all(), [
                    "api_key"=>'required|max:100|regex:/[a-zA-z0-9\-]/i',  
                    "bot_id" => 'required|regex:/[0-9a-zA-Z]{2,50}/|max:50',
                    "customer" => 'required|max:10|regex:/[0-9]/i',
                    "name"=>'required|regex:/[a-z A-z]/i',
                    "web_user_id"=>'required|max:10|regex:/[0-9]/i'

                ]);  


                   
                $api_key = $request->get('api_key');
                $bot_id = $request->get('bot_id');
                $customer = $request->get('customer');
                $web_user_id = $request->get('web_user_id');
                $name = $request->get('name');
                $attrval=str_replace(" ","%20",$name);
                $attr="userId";


                $url="https://api.engati.com/bot-api/v1.0/customer/$customer/bot/$bot_id/users?attribute_name=$attr&attribute_value=$attrval";

               
              

                // API endpoint URL
              

                // Initialize cURL session
                $curl = curl_init($url);

                // Set cURL options
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    'Authorization: Basic ' . $api_key
                   
                ));

                curl_getinfo($curl, CURLINFO_HTTP_CODE);

                // Execute cURL session and store the response

                $response = curl_exec($curl);

                // Check for cURL errors
                if (curl_errno($curl)) {
                    echo 'cURL error: ' . curl_error($curl);
                }

                // Close cURL session
                curl_close($curl);

                // Output the response from the server
                     $data = json_decode($response, true);

                     
                    if($data['user'][0]['user_id']!='')
                    {
               
                            $user_id=$data['user'][0]['user_id'];
                            $url="https://api.engati.com/bot-api/v1.0/customer/$customer/bot/$bot_id/user/$user_id/conversations";

                           
                          

                            // API endpoint URL
                          

                            // Initialize cURL session
                            $curl = curl_init($url);

                            // Set cURL options
                            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                                'Content-Type: application/json',
                                'Authorization: Basic ' . $api_key
                               
                            ));

                            curl_getinfo($curl, CURLINFO_HTTP_CODE);

                            // Execute cURL session and store the response

                            $response = curl_exec($curl);

                            // Check for cURL errors
                            if (curl_errno($curl)) {
                                echo 'cURL error: ' . curl_error($curl);
                            }

                           
                            // Close cURL session
                            curl_close($curl);

                               //echo $response;
                                    $data = json_decode($response, true);

                                    //print_r($data);

                                    // Check if decoding was successful
                                    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
                                        echo 'JSON decoding error: ' . json_last_error_msg();
                                    } else {
                                        // Access the data from the PHP array
                                        $user_id = $data['user_id'];
                                        $start_date=$data['start_date'];
                                        $end_date=$data['end_date'];
                                       // $i=0;

                                        foreach($data['conversations'] as $conversation)
                                        {
                                                 $response = $conversation['response'];
                                                 $sender = $conversation['sender'];
                                                 $message_type = $conversation['message_type'];
                                                 $user_platform= $conversation['user_platform'];
                                                 $timestamp=$conversation['timestamp'];
                                                 
                                                 $type= $conversation['type'];
                                                
                                                 


                                                 DB::table('tbl_saveresponse_survey')->insert([
                                                            'user_name'=>$name,
                                                            'bot_id'=>$bot_id,
                                                            'api_key'=>$api_key,
                                                            'customer'=>$customer,
                                                            'web_user_id'=>$web_user_id,
                                                            'response' => $response,
                                                            'sender' => $sender,
                                                            'user_id' => $user_id,
                                                            'message_type' => $message_type, 
                                                            'type' => $type,
                                                            'user_platform' => $user_platform,
                                                            'start_date' => $start_date,
                                                            'timestamp'=> $timestamp,
                                                            'end_date' => $end_date
                                                        ]);


                                                // echo "Survey added successfully.";
                                                 
                                               
                                        }
                                        

                                        
                                    }
                  }        








    }

    public function questiondata(Request $request){

                  $user_id = $request->get('user_id');    

                 $active_surveys = DB::table('dwe_org_interaction_header')
                                        ->select(
                                            'dwe_org_interaction_header.*',
                                            'dwe_org_schedule_evt.schedule_title',
                                            'dwe_org_schedule_evt.start_dt as start_date',
                                            'dwe_org_schedule_evt.end_dt as end_date',
                                            'dwr_org_questionnaire_set.*',
                                            'dwr_org_questionnaire.*'
                                        )
                                        ->join('dwr_org_questionnaire_set_rln', 'dwr_org_questionnaire.question_key', '=', 'dwr_org_questionnaire_set_rln.question_key')
                                        ->join('dwr_org_questionnaire_set', 'dwr_org_questionnaire_set.questionnaire_set_key', '=', 'dwe_org_interaction_header.questionnaire_set_key')
                                        ->join('dwe_org_schedule_evt', 'dwe_org_schedule_evt.schedule_key', '=', 'dwe_org_interaction_header.schedule_key')
                                        ->where('dwe_org_interaction_header.respondent_key', '=', $user_id)
                                        ->where('dwe_org_interaction_header.schedule_status', '=', 'A')
                                        ->get();

                      print_r($active_surveys);
                      foreach($active_surveys as $survey){

                        $datamerge[]=array(
                                              
                                                                                             
                                              
                                               "question_title"=>$survey->schedule_title, 
                                               "max_score"=>$survey->max_score, 
                                               "min_score"=>$survey->min_score,
                                              
                                               "overall_remark_ind"=>$survey->overall_remark_ind,
                                               "answers"=>array(["answer"=>$survey->option_a_title,"option_weight"=> $survey->option_a_weight],["answer"=>$survey->option_b_title,"option_weight"=> $survey->option_b_weight],["answer"=>$survey->option_c_title,"option_weight"=> $survey->option_c_weight],["answer"=>$survey->option_d_title,"option_weight"=> $survey->option_d_weight],["answer"=>$survey->option_e_title,"option_weight"=> $survey->option_e_weight],["answer"=>$survey->option_f_title,"option_weight"=> $survey->option_f_weight])

                                           );
                      }
    }

    
}
