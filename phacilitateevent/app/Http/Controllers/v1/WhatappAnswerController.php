<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class WhatappAnswerController extends Controller
{
    
    public function index(Request $request)
    {   
       

//print_r($request);
                $question_key=$request->get('question_key');
                $phoneno=$request->get('phoneno');
                $option_weight=$request->get('option_weight');
                $option_value=stripslashes($request->get('option_value'));
                $sequence=$request->get('sequence');
                $org_key=$request->get('org_key');
                $id=0;
             
              if(strlen($phoneno)>10){
                   $phoneno=substr($phoneno,2,10);
              }

              $seldata=DB::table('pre_candidates')->select('id')->where('mobile_nbr',$phoneno)->first();

                if ($seldata !== null) {
                   $id = $seldata->id;
                   $response_dt=date('Y-m-d H:i:s');

                    DB::table('dwe_candidate_interaction_response')
                        ->where('question_key', $question_key)
                        ->where('respondent_key', $id)
                        ->delete();
if($option_weight!=''&& $option_weight!=0){



                   $values = array('question_key' => $question_key,'lang_cd'=>'en','response_dt' => $response_dt,'option_response' => $option_value,'response_score'=>$option_weight,'sequence_nbr'=>$sequence,'respondent_key'=>$id,'org_key'=>$org_key);
                        DB::table('dwe_candidate_interaction_response')->insert($values);


                      
                       return response()->json(['status'=>1,'message'=>'success','question_key'=>$question_key, 'phoneno'=>$phoneno, 'option_weight'=>$option_weight,'org_key'=>$org_key,'option_response'=>$option_value]);
                       }else{
                       
                        return response()->json(['status'=>1,'message'=>'success','question_key'=>$question_key, 'phoneno'=>$phoneno, 'option_weight'=>$option_weight,'org_key'=>$org_key,'option_response'=>$option_value]);
                       
                       }
                  
                   
                } else {

                     return response()->json(['status'=>0,'message'=>'No data found','question_key'=>$question_key, 'phoneno'=>$phoneno, 'option_weight'=>$option_weight,'org_key'=>$org_key,'option_response'=>$option_value]);

                   
                }


    


        }

    }

    
    

