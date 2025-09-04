<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests;

//=========================
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;
use DB;
use Helpers;



class OrganizationDetailController extends Controller
{
    

    public function OrganizationDetail(Request $request)
    {
            
            $validator= Validator::make($request->all(), [
                'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
                'clientCode' => 'required|regex:/[0-9A-Za-z\-]{2,50}/|max:50'
                  
            ]);
            if ($validator->fails()) {
                    $errors = $validator->errors();
                    foreach ($errors->all() as $message) {
                        return response()->json(['status'=>0,'message'=>$message,'clientName'=>'','clientCode'=>'','baseURL'=>'','termsAndConditionsURL'=>'','faqURL'=>'']);

                    }
            }

            $code=$request->get('clientCode');
            $language=$request->get('languageCode');

            /*Get organization details using code*/
            $organisation_details=  DB::transaction(function ($dd) use ($code,$language) {

                    
                    $dd = DB::select(DB::raw('BEGIN'));
                    $dd = DB::select(DB::raw("call get_organisation_details('".$language."',null,'".$code."','org_details_cursor')"));
                    $dd = DB::select(DB::raw("FETCH ALL FROM org_details_cursor"));   
                    return $dd;  
            });  
           
            $count_org=count($organisation_details);
            if( $count_org>0){
                  if(!is_null($organisation_details)) {
                      $client_name=$organisation_details[0]->org_name;
                      $client_id=$organisation_details[0]->org_cd;
                      $org_key=$organisation_details[0]->org_key;
                      $terms_and_conditions=url('/').'/organizationTermscondition/';
                      $faqurl=$organisation_details[0]->org_website;
                      $siteUrl=url('/');
                      
                      return response()->json(['status'=>1,'message'=>'Success','org_key'=>$org_key,'clientName'=>$client_name,'clientCode'=>$client_id,'baseURL'=>$siteUrl,'termsAndConditionsURL'=>$terms_and_conditions,'faqURL'=>$faqurl]);


                  }else{

                      return response()->json(['status'=>0,'message'=>$validator->errors(),'org_key'=>$org_key,'clientName'=>'','clientCode'=>'','baseURL'=>'','termsAndConditionsURL'=>'','faqURL'=>'']);


                  }
            }else{

              return response()->json(['status'=>0,'message'=>'No data found.','org_key'=>$org_key,'clientName'=>'','clientCode'=>'','baseURL'=>'','termsAndConditionsURL'=>'','faqURL'=>'']);

          }

    }

    public function LanguageSelect(Request $request)
    {
     
            $datamerge=array();
            $validator= Validator::make($request->all(), [
                'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',
                'clientCode' => 'required|alpha_num|regex:/[0-9A-Za-z\-]{2,50}/|max:50'
                  
            ]);
            if ($validator->fails()) {
                  $errors = $validator->errors();
                  foreach ($errors->all() as $message) {
                      return response()->json(['status'=>0,'message'=>$message,'language'=>$datamerge]);

                  }
            }

            $code=$request->get('clientCode');
            $language=$request->get('languageCode');

            /*Get the organization language*/
            $organisationlanguage_details =  DB::transaction(function ($paramlist) use ($code, $language)
            {
              $paramlist = DB::select(DB::raw('BEGIN'));
              $paramlist = DB::select(DB::raw("CALL get_org_available_languages('".$language."',null,'".$code."','org_languages_cursor')"));
              $paramlist = DB::select(DB::raw("FETCH ALL FROM org_languages_cursor"));  
              return $paramlist;  
            });
           
          
              $count_language=count($organisationlanguage_details);
              

                  if(!is_null($organisationlanguage_details)) {
                   
                    for($x=0;$x<count($organisationlanguage_details);$x++){
                    
                      $data['name']=$organisationlanguage_details[$x]->lang_name;
                      $data['code']=strtolower($organisationlanguage_details[$x]->lang_cd);
        
                      $datamerge[]=array("name"=>$data['name'],"code"=> $data['code']);
                    }

                      
                      return response()->json(['status'=>1,'message'=>'Success','language'=>$datamerge]);


                  }else{

                      return response()->json(['status'=>0,'message'=>$validator->errors(),'language'=>$datamerge]);


                  }
             

    
    }


}
