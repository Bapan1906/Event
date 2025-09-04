<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use DateTime;
use DatePeriod;
use DateInterval;
use DateTimeZone;
use Session;
use App\Mail\SendEmail;


class ManagerDashboardController extends Controller
{
	/*Manager dashboard section type*/
	public function index(Request $request)
  	{ 
  	 			$startkey=202305;
	   		$end_key   = 202305;
	   		$validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]); 
	   		if ($validator->fails()) 
	   		{
	                $errors = $validator->errors();
	                foreach ($errors->all() as $message) {
	                     return response()->json(['status'=>0,'message'=>$message,'group_list'=>null]);

	                }
        }else{

        			$org_key =$request->get('org_key');
				      $language=$request->get('languageCode');
	            $emp_id=$request->get('emp_id');
			   
				     	$get_rpt_timeline_data =  DB::transaction(function ($paramlist) use($startkey,$end_key,$org_key)
					    {
					      $paramlist = DB::select(DB::raw('BEGIN'));
					      $paramlist = DB::select(DB::raw("CALL get_rpt_section_data($startkey,$end_key,$org_key, 1111, 'ALL',1,1,'report_cursor')"));
					      $paramlist = DB::select(DB::raw("FETCH ALL FROM report_cursor"));  
					      return $paramlist;  
					    });
					   // $charts= ['chart-name' => 'Enagement Component','url_for_chart_date' => ''],['chart-name' => 'Overall Component', 'url_for_chart_date' => ''],
						// 					      [ 'chart-name' => 'Gender Wise View','url_for_chart_date' => ''];

							    	$groupList = [];
										$groupDetails = [
										    [
										        'chart-name' => 'Enagement Component',
										        'url_for_chart_data' => 'employmentDashboard',
										    ],
										    [
										        'chart-name' => 'Overall Component',
										        'url_for_chart_data' => 'managerDashboardOverallComponent',
										    ],
										    [
										        'chart-name' => 'Gender Wise View',
										        'url_for_chart_data' => 'managerDashboardgenderwise',
										    ],
										];

										$groupList[] = $groupDetails;

				     	if(!is_null($get_rpt_timeline_data) && count($get_rpt_timeline_data)>0) 
				     	{
							          foreach($get_rpt_timeline_data as $employment){
							          		
							             	$datadisplay=$employment->twin_element_group_name;
							             	


												}
												$employment=array('group_name'=>$datadisplay,'group_details'=>$groupDetails);
												//array_push($employment,$groupList);			
							 					return response()->json(['status'=>1,'message'=>'Success', 'group_list'=>$employment]);

				 			}  else{
				 								return response()->json(['status'=>0,'message'=>'No data found', 'group_list'=>null]);


				 			}       
				}
  }
  /*Employment section dashboard*/
  public function employment(Request $request)
  { 
     
     	$p_etwin_key = 1111;
	   $startkey=202305;
	   $end_key   = 202305;
	   $month_key    = 202303;
	 
	 

	      $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]); 

        if($validator->fails()) {
	                $errors = $validator->errors();
	                foreach ($errors->all() as $message) {
	                     return response()->json(['status'=>0,'message'=>$message,'employmentlist'=>null]);

	                }
        }else{
        	  $org_key =$request->get('org_key');
			      $language=$request->get('languageCode');
            $emp_id=$request->get('emp_id');
			   
					   $get_rpt_timeline_data =  DB::transaction(function ($paramlist) use($startkey,$end_key,$org_key)
					    {
					      $paramlist = DB::select(DB::raw('BEGIN'));
					      $paramlist = DB::select(DB::raw("CALL get_rpt_section_data($startkey,$end_key,$org_key, 1111, 'ALL',1,1,'report_cursor')"));
					      $paramlist = DB::select(DB::raw("FETCH ALL FROM report_cursor"));  
					      return $paramlist;  
					    });
				
			   	  if(!is_null($get_rpt_timeline_data) && count($get_rpt_timeline_data)>0) {
				          foreach($get_rpt_timeline_data as $employment){
				          	$heading=$employment->twin_element_group_name;

				          			$datamerge_employment[]=array(
																	          			
																	          			'twin_element_name'=>$employment->twin_element_name,
																	          			'avg_score'=>$employment->avg_score,
																	          			
																	          	  	);

				          }
				          			$employment=array( 
				          												'heading'=>'Engagement Component',

				          												'employment_type'=>$datamerge_employment,

				          									);				

				            return response()->json(['status'=>1,'message'=>'Success', 'employmentlist'=>$employment]);

				    } else{
				    	      return response()->json(['status'=>0,'message'=>'No data found','employmentlist'=>null]);

				    }     

			 

					}
	}

	/*Overallcomponent dashboard graph*/
	public function overallcomponent(Request $request)
  	{ 
     
      $p_etwin_key = 1111;
	   $startkey=202305;
	   $end_key   = 202305;
	   $month_key    = 202303;
	 
	 //die;

	      $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]); 

        if ($validator->fails()) {
	                $errors = $validator->errors();
	                foreach ($errors->all() as $message) {
	                     return response()->json(['status'=>0,'message'=>$message,'employmentlist'=>null]);

	                }
        }else{
        	  $org_key =$request->get('org_key');
			      $language=$request->get('languageCode');
            $emp_id=$request->get('emp_id');
			   
					   $get_rpt_timeline_data =  DB::transaction(function ($paramlist) use($startkey,$end_key,$org_key)
					    {
					      $paramlist = DB::select(DB::raw('BEGIN'));
					      $paramlist = DB::select(DB::raw("CALL get_rpt_section_data($startkey, $end_key, -1, 1111, 'ALL',1,1,'report_cursor')"));
					      $paramlist = DB::select(DB::raw("FETCH ALL FROM report_cursor"));  
					      return $paramlist;   
					    });
				
			   	  if(!is_null($get_rpt_timeline_data) && count($get_rpt_timeline_data)>0) {
				          foreach($get_rpt_timeline_data as $overallcomponent)
				          {

				          			 	  $avg_score_engagement = $overallcomponent->avg_score;
											  $excellent_etwin_cnt = ($overallcomponent->excellent_etwin_cnt/$overallcomponent->etwin_cnt);
											  $excellent_etwin_percent = round(number_format($excellent_etwin_cnt * 100, 2));
											  $very_good_etwin_cnt = ($overallcomponent->very_good_etwin_cnt/$overallcomponent->etwin_cnt);
											  $very_good_etwin_percent = round(number_format($very_good_etwin_cnt * 100, 2));
											  $good_etwin_cnt = ($overallcomponent->good_etwin_cnt/$overallcomponent->etwin_cnt);
											  $good_etwin_percent = round(number_format($good_etwin_cnt * 100, 2));
											  $moderate_etwin_cnt = ($overallcomponent->moderate_etwin_cnt/$overallcomponent->etwin_cnt);
											  $moderate_etwin_percent = round(number_format($moderate_etwin_cnt * 100, 2));
											  $fair_etwin_cnt = ($overallcomponent->fair_etwin_cnt/$overallcomponent->etwin_cnt);
											  $fair_etwin_percent = round(number_format($fair_etwin_cnt * 100, 2));
											  $poor_etwin_cnt = ($overallcomponent->poor_etwin_cnt/$overallcomponent->etwin_cnt);
											  $poor_etwin_percent = round(number_format($poor_etwin_cnt * 100, 2));
							  					

				          					$datamerge_employment[]=array(
																	          			
																	          			'twin_element_name'=>$overallcomponent->twin_element_name,
																	          			'excellent_etwin_percent'=>$excellent_etwin_percent,
																	          			'very_good_etwin_percent'=>$very_good_etwin_percent,
																	          			'good_etwin_percent'=>$good_etwin_percent,
																	          			'moderate_etwin_percent'=>$moderate_etwin_percent,
																	          			'fair_etwin_percent'=>$fair_etwin_percent,
																	          			'poor_etwin_percent'=>$poor_etwin_percent
																	          			
																	          			
																	          	  	);

				          }
				          					$overallcomponent=array( 
				          												'heading'=>'Overall Component',

				          												'employment_type'=>$datamerge_employment,

				          									);				

				            return response()->json(['status'=>1,'message'=>'Success', 'employmentlist'=>$overallcomponent]);

				    } else{
				    	      return response()->json(['status'=>0,'message'=>'No data found','employmentlist'=>null]);

				    }     

			 

					}
		}

	/*Gender wise dashboard graph*/
	public function genderwise(Request $request)
  	{ 
      $p_etwin_key = 1111;
	   $end_key   = date('Ym');
	   $startkey=date('Ym',strtotime('-3 month'));
	 
	 

	      $validator= Validator::make($request->all(), [
            'languageCode'=>'required|max:3|regex:/[a-zA-z]/i',  
            'org_key' => 'required|regex:/[0-9\-]{2,50}/|max:50',
            'userId' => 'required|max:10|regex:/[0-9]/i'

              
        ]); 

        if ($validator->fails()) {
	                $errors = $validator->errors();
	                foreach ($errors->all() as $message) {
	                     return response()->json(['status'=>0,'message'=>$message,'employmentlist'=>null]);

	                }
        }else{
        	  		$org_key =$request->get('org_key');
			      $language=$request->get('languageCode');
            	$emp_id=$request->get('emp_id');
			   
					   $element_summary_mo_data_gender =  DB::transaction(function ($paramlist) use($startkey,$end_key,$org_key)
						    {
						      $paramlist = DB::select(DB::raw('BEGIN'));
						      $paramlist = DB::select(DB::raw("CALL get_etwin_element_summary_mo_data($startkey, $org_key, 10001, 'P','GENDER','summary_cursor')"));
						      $paramlist = DB::select(DB::raw("FETCH ALL FROM summary_cursor"));  
						      return $paramlist;  
						    });

					   			$maleCount=0;
					   			$femaleCount=0;
					   	 		$twin_array=array('Pride','Commitment','Advocacy ','Engagement');
					   	 		$total_geder = count($element_summary_mo_data_gender); 

			   	 		 if(!is_null($element_summary_mo_data_gender) && count($element_summary_mo_data_gender)>0) {
				          foreach($element_summary_mo_data_gender as $genderwise){

				          					if($genderwise->hr_dimension_name=='M')
														{
															$maleCount ++;
														}

														if($genderwise->hr_dimension_name=='F')
														{
															$femaleCount ++;
														}

														$male_percentage = ($maleCount / $total_geder)*100;
														$female_percentage = ($femaleCount / $total_geder)*100;
				          		if(in_array($genderwise->twin_element_name,$twin_array)){


				          				


				          			if($genderwise->hr_dimension_name=="M"){

				          				$datamerge_genderwise_male[]=array(
																			          			
																			          			'twin_element_name'=>$genderwise->twin_element_name,

																			          			'avg_score'=>$genderwise->avg_score
																			          		
																			          			

																	          				);
				          		
				          		}else{
				          				$datamerge_genderwise_female[]=array(
																			          			
																			          			'twin_element_name'=>$genderwise->twin_element_name,
																			          			
																			          			'avg_score'=>$genderwise->avg_score
																			          																				          			

																	          				);

				          		}
										}

				          }

				                $gendermale[]=array(
				          											'gender_name'=>'MALE',
				          											'total_percentage'=>$male_percentage,
				          											'gender_details'=>$datamerge_genderwise_male
				          									 );
				                $genderfemale[]=array(
				          											'gender_name'=>'FEMALE',
				          											'total_percentage'=>$female_percentage,
				          											'gender_details'=>$datamerge_genderwise_female
				          									 );
				          						

				            return response()->json(['status'=>1,'message'=>'Success', 'gender_list'=> array_merge($gendermale,$genderfemale)]);

				    } else{
				    	      return response()->json(['status'=>0,'message'=>'No data found','employmentlist'=>null]);

				    }     

			 					

							

					}
		}
	}
	