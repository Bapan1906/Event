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
                        //'storeId' => 'required'
                        'user_id' => 'required'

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
                    //$userId = $request->get('storeId');
                    $userId = $request->get('user_id');

                    $test = $_REQUEST;

                		#fetch guestphone for the particular user
                    	$customers = DB::table('customers')
                        				->select('id','event_id','category_id','full_name','phone_no','email','status', 'is_verified')
                        				->where('qr_id',$guestphone)
                        				->first();
                       	//echo 'Helloo'; exit();
                        //echo '<pre>'; print_r($customers); exit();
                    
						$user = DB::table('users')
									->select('id','name','status', 'role_id')
									->where('id',$userId)
									->first();

						//$user_role = DB::table('roles')->select('id','title','is_admin')->where('id',$user->role_id)->first();
                         
						$checkLog = DB::table('app_login_log')
										->where('event_id', $customers->event_id)
										->where('customer_id', $customers->id)
										->where('login_id', $userId)
										->orderBy('id', 'DESC')
										->first();

						$logCount = DB::table('app_login_log')
										->where('event_id', $customers->event_id)
										->where('customer_id', $customers->id)
										->where('login_id', $userId)
										->count();

						//echo $logCount; exit();

						if(is_null($checkLog))
						{
							//echo '*****'; exit();
							$customer_entry = 'in';
						}
						elseif($logCount > 0 && $user->role_id!=$checkLog->role_id)
						{
							echo '/////'; exit();
							//
							//if($checkLog->customer_entry_point >0)	
							if($checkLog->customer_entry_point == 'in')	
							{
								//$customer_entry = $checkLog->customer_entry_point+1;
								$customer_entry = 'out';
							}
							else
							{
								//$customer_entry = 1;	
								$customer_entry = 'in';	
							}

						}
						elseif($logCount > 0 && $user->role_id==$checkLog->role_id )
						{
							//echo '++++'; exit();
							//echo $checkLog->customer_entry_point; exit();
							//$customer_entry = 2;
							//if($checkLog->customer_entry_point >0)	
							if($checkLog->customer_entry_point == 'out')	
							{
								//echo '@@@'; exit();
								//$customer_entry = $checkLog->customer_entry_point+1;
								
									$customer_entry = 'in';
							}
							else
							{
								//echo '++++'; exit();
								//$customer_entry = 2;	
								$customer_entry = 'out';	
							}
						}

						 

						//echo '<pre>'; print_r($logInsert); exit();

						if(!is_null($user))
						{
							$logInsert = [
								'login_id' => $userId,
								'role_id' => $user->role_id,
								'customer_id' => $customers->id,
								'event_id' => $customers->event_id,
								'customer_entry_point' => $customer_entry,
								'scan_time' => date('Y-m-d h:i:s')
							];

                                if(is_null($customers))
								{
									$message = 'QR code not Exist. Please check the guest details.';
                                   	return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
								}
								else
								{
									$custverify = $customers->is_verified;
									if($custverify == 0)
									{

										
										//echo '++++'; exit();
										

										DB::table('customers')
												->where('qr_id', $guestphone)
												->update(['is_verified' => 1]);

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
										
										$fullName = $customers->full_name;
										$email    = $customers->email;
										$category_name = $category_name; 

										DB::table('app_login_log')->insert($logInsert);

										//echo '<pre>'; print_r($datamerge); exit();
									 	$message = "QR code verified Sucessfully.";

										return response()->view('html_response', compact('message','fullName','email','category_name', 'facility'), 200)->header('Content-Type', 'text/html');
									}
									else
									{
										$check = DB::table('app_login_log')
											->where('event_id', $customers->event_id)
											->where('customer_id', $customers->id)
											->where('login_id', $userId)
											//->orderBy('id', 'DESC')
											->first();

											if(is_null($check))
											{
												DB::table('app_login_log')->insert($logInsert);

												$message = "QR code verified Sucessfully.";
												return response()->view('html_response', compact('message'), 200)->header('Content-Type', 'text/html');
											}
											else
											{
												$checkRole = $check->role_id;
												if($checkRole == 6)
												{
													DB::table('app_login_log')->insert($logInsert);

													$againCheck = DB::table('app_login_log')
																->where('event_id', $customers->event_id)
																->where('customer_id', $customers->id)
																->where('login_id', $userId)
																->orderBy('id', 'DESC')
																->first();

													$message = $againCheck->customer_entry_point;
													return response()->view('html_response', compact('message'), 200)->header('Content-Type', 'text/html');
												}
												else
												{
													DB::table('app_login_log')->insert($logInsert);

													$message = "QR Code already verified.";
													return response()->view('html_response', compact('message'), 200)->header('Content-Type', 'text/html');
												}

												
											}
									}
									/*
									else
									{
										//echo '/////'; exit();
										DB::table('app_login_log')->insert($logInsert);

										$message = "QR Code already verified.";
										//return response()->json(['status'=>1,'message'=>'Insertion Successfull']);
										return response()->view('html_response', compact('message'), 200)->header('Content-Type', 'text/html');
	                                }
	                                */
                            	}
						}
						else
						{
							$message = 'Administrator Login not verified. Please check the guest details.';
								return response()->view('html_response', compact('message','datamerge'), 200)->header('Content-Type', 'text/html');
						}
                   
    }
        

    }

    
    

