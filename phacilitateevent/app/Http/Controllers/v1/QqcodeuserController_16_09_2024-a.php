<?php

namespace App\Http\Controllers\v1;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;
//use App\Terms;

class QqcodeuserController extends Controller
{
    
    public function index(Request $request)
    {   
       
			$datamerge=array();
             $relationtype=array();
             $facility = array();
			 $message = '';
             #Email validation 
             
                    $validator= Validator::make($request->all(), [                        
                        
                       
                        'guestphone' =>'required',
                        'userId' => 'required'

                    ]);
                    
                    if ($validator->fails()) {
                        
                        $errors = $validator->errors();
                        foreach ($errors->all() as $message) 
                        {
							$message = "can't be blank....";
                          
						   return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');

                        }
                    }
                    
					//$storeId=$request->get('storeId');
                    $guestphone=$request->get('guestphone');
                    $userId = $request->get('userId');

                    		#fetch guestphone for the particular user
                        	$customers = DB::table('customers')
                            				->select('id','event_id','category_id','full_name','phone_no','email','status', 'is_verified')
                            				->where('qr_id',$guestphone)
                            				->first();

                            //echo '<pre>'; print_r($customers); exit();
                    
							$user_type = DB::table('facilitated_items')
										->select('facilitated_items.facilited_items', 'facilitated_items.facilited_id')
										->join('user_to_facility_maps', 'facilitated_items.facilited_id', '=', 'user_to_facility_maps.facility_id')
										->where('user_to_facility_maps.user_id',$userId)
										->first();
						//echo '<pre>'; print_r($user_type); exit();
                         
                         $logInsert = [
								'login_id' => $userId,
								'customer_id' => $customers->id,
								'event_id' => $customers->event_id,
								'scan_time' => date('Y-m-d h:i:s')
						]; 

						if($user_type->facilited_items == 'Exit')
						{
							$check = DB::table('app_login_log')
											->where('event_id', $customers->event_id)
											->where('customer_id', $customers->id)
											->where('login_id', $userId)
											->first();
							if(count($check) > 0)
							{
								DB::table('app_login_log')->insert($logInsert);
							}
							else{

								$message = 'Customer not registerd. Please verify';
                                   	return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
							}
						}       
						elseif ($user_type->facilited_items == 'Register') 
						{

                                if(is_null($customers))
								{
									$message = 'QR code not Exist. Please check the guest details.';
                                   	return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
								}
								else
								{
									$check = DB::table('app_login_log')
											->where('event_id', $customers->event_id)
											->where('customer_id', $customers->id)
											->where('login_id', $userId)
											->first();

									if(count($check) > 0)
									{
										$message = "Customer already verified by this store.";
											return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
									
										DB::table('app_login_log')->insert($logInsert);
									}
									else
									{

										//if($customers->is_verified == 0)
										//{
										DB::table('customers')
												->where('qr_id', $guestphone)
												->update(['is_verified' => 1]);

										//$user_role->id;
										$category_id = $customers->category_id;
								
										$categories = DB::table('categories')->select('category_name')->where('id',$category_id)->first();	
										$category_name = $categories->category_name;
	                                	//print_r($customers); exit();

	                                	$checkF = DB::table('facilitated_items')
														->select('facilitated_items.facilited_items')
														->where('facilitated_items.category_id', $category_id)
														//->where('facilitated_items.role_id', $user_role->id)
														->get();

										foreach($checkF as $chk)
										{
											$facility[] = [
												$chk->facilited_items
											];
										}
										//echo '<pre>'; print_r($facility); exit();
										//print_r($checkF); exit();
										//if(is_null($checkF))
										//{
										
										$customer_id = $customers->id;
										$event_id    = $customers->event_id;
										$datamerge=array(
														
											"fullName"=> $customers->full_name,
											"email"=> $customers->email,
											"phoneNo"=> $customers->phone_no,
											"category_name"=> $category_name
														
										);
										$fullName = $customers->full_name;
										$email    = $customers->email;
										$category_name = $category_name;
										
									 	$activeCustomers = DB::table('customer_verify')
									 			->where('customer_id', $customer_id)
									 			//->where('role_id', $storeId)
									 			->where('event_id', $event_id)
									 			->get(); 
									 	// Fetch Customers with 'active' status

										$message = "QR code verified Sucessfully.";
										//return response()->json(['status'=>1,'message'=>'Insertion Successfull']);
										return response()->view('html_response', compact('message','fullName','email','category_name', 'facility'), 200)->header('Content-Type', 'text/html');
	                                	//}
		                                
	                                }
                            	}
						}
						elseif ($user_type->facilited_items == 'Lunch')
						{

							$check = DB::table('app_login_log')
											->where('event_id', $customers->event_id)
											->where('customer_id', $customers->id)
											->where('login_id', $userId)
											->first();
							if(is_null($check))
							{
								
								$message = 'Customer not registerd. Please verify';
                                   	return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
							}
							else	
							{
								
								DB::table('app_login_log')->insert($logInsert); 

								$message = 'Welcome to Lunch';
                                   	return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
                            }
						}
						else
						{
							$message = 'Administrator Login not verified. Please check the guest details.';
								return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
						}
						//}
						//else
						//{
						//		 $message = 'Administrator Login not verified. Please check the guest details.';
									// return response()->json(['status'=>0,'message'=>'Please check the guest details','guestInfo'=>null]);
						//		  return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
                        //}
                    
                      
                   
    }
        

    }

    
    

